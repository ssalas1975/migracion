import IParticipant from "../../Core/Participant/interfaces/IParticipant";
import IParticipantDataProvider from "../../Core/Participant/interfaces/IParticipantDataProvider";
import IVoteResult from "../../Core/Voter/interfaces/IVoteResult";
import IVoteChecker from "../../Core/Voter/interfaces/VoteChecker/IVoteChecker";
import GigyaParticipant from "../ParticipantProviders/GeC/Gigya/GigyaParticipant";
import VoteResult from "../VoteResult";

export default class GeCVoteChecker implements IVoteChecker {
  participantDataProvider: IParticipantDataProvider<GigyaParticipant>;
  endpoint: string = "/wp-json/vocce/v1/check-vote";

  constructor(
    participantDataProvider: IParticipantDataProvider<GigyaParticipant>
  ) {
    this.participantDataProvider = participantDataProvider;
  }

  /**
   * Check if current user can vote
   * @param contestIdentifier
   * @param candidateIdentifier
   * @returns
   */
  async canVote(contestIdentifier: string): Promise<IVoteResult> {
    const participant: GigyaParticipant =
      await this.participantDataProvider.getCurrentParticipant();
    if (!participant) {
      return new VoteResult(false, "Debes iniciar sesión para participar");
    }

    return await this.call(participant, contestIdentifier);
  }

  /**
   * Calls to WP api to check if user can vote
   */
  async call(
    participant: GigyaParticipant,
    contestIdentifier: string
  ): Promise<IVoteResult> {
    try {
      const response = await fetch(this.getEndpointPath() + this.endpoint, {
        method: "POST",
        body: JSON.stringify({
          uid: participant.id,
          contest: contestIdentifier,
        }),
        headers: { "Content-type": "application/json; charset=UTF-8" },
      });
      return this.handleResponse(response);
    } catch (error) {
      return new VoteResult(false, error);
    }
  }

  /**
   * Handles response and return IVoteResult
   * @param response
   * @returns
   */
  async handleResponse(response: Response): Promise<IVoteResult> {
    let data = await response.json();

    if (response.ok && data.result) {
      return new VoteResult(true, "");
    }

    return new VoteResult(false, data.message);
  }

  /**
   * Gets the root path from the current URL
   * @returns
   */
  getEndpointPath(): string {
    return (
      "/" + document.location.pathname.split("/").find((part) => part != "")
      // document.location.origin
    );
  }
}

export { GeCVoteChecker };
