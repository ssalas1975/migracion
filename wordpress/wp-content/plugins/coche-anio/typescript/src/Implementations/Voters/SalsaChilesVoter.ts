import IParticipantDataProvider from "../../Core/Participant/interfaces/IParticipantDataProvider";
import IVoter from "../../Core/Voter/interfaces/IVoter";
import IVoteResult from "../../Core/Voter/interfaces/IVoteResult";
import IVoteChecker from "../../Core/Voter/interfaces/VoteChecker/IVoteChecker";
import IVoteStorager from "../../Core/VoteStorager/IVoteStorager";
import GigyaParticipant from "../ParticipantProviders/GeC/Gigya/GigyaParticipant";
import VoteResult from "../VoteResult";

export default class SalsaChilesVoter implements IVoter {
  voteChecker: IVoteChecker;
  storager?: IVoteStorager;
  participantDataProvider: IParticipantDataProvider<GigyaParticipant>;
  endpoint: string = "/wp-json/vocce/v1/vote";

  constructor(
    participantDataProvider: IParticipantDataProvider<GigyaParticipant>,
    voteChecker: IVoteChecker,
    storager?: IVoteStorager
  ) {
    this.participantDataProvider = participantDataProvider;
    this.voteChecker = voteChecker;
    this.storager = storager;
  }

  /**
   * Votes for a candidate
   * @param contestIdentifier
   * @param candidateIdentifier
   */
  async vote(
    contestIdentifier: string,
    candidateIdentifier: string
  ): Promise<IVoteResult> {
    //Participante
    const participant =
      await this.participantDataProvider.getCurrentParticipant();
    if (!participant) {
      return new VoteResult(false, "Inicia sesión para poder participar");
    }

    //Check if can vote
    const canVote: IVoteResult = await this.voteChecker.canVote(
      contestIdentifier
    );
    if (canVote.result) {
      return await this.call(
        participant,
        contestIdentifier,
        candidateIdentifier
      );
    }

    return canVote;
  }

  /**
   * Votes a candidate
   */
  async call(
    participant: GigyaParticipant,
    contestIdentifier: string,
    candidateIdentifier: string
  ): Promise<IVoteResult> {
    try {
      const response = await fetch(this.getEndpointPath() + this.endpoint, {
        method: "POST",
        body: JSON.stringify({
          participant: participant,
          contest: contestIdentifier,
          candidate: candidateIdentifier,
        }),
        headers: { "Content-type": "application/json; charset=UTF-8" },
      });

      return this.handleResponse(
        participant,
        contestIdentifier,
        candidateIdentifier,
        response
      );
    } catch (error) {
      console.log("En el catch", error);
      return new VoteResult(false, error);
    }
  }

  /**
   * Handles response and return IVoteResult
   * @param response
   * @returns
   */
  async handleResponse(
    participant: GigyaParticipant,
    contestIdentifier: string,
    candidateIdentifier: string,
    response: Response
  ): Promise<IVoteResult> {
    const data = await response.json();
    if (response.ok && data.result) {
      this.saveToStorage(participant, contestIdentifier, candidateIdentifier);
      return new VoteResult(true, "");
    }

    return new VoteResult(false, data.message);
  }

  /**
   * Storage vote
   * @param participant
   * @param candidateIdentifier
   */
  saveToStorage(
    participant: GigyaParticipant,
    contestId: string,
    candidateIdentifier: string
  ) {
    if (this.storager) {
      this.storager.set(contestId, candidateIdentifier);
    }
  }

  /**
   * Gets the root path from the current URL
   * @returns
   */
  getEndpointPath(): string {
    return (
      "/" + document.location.pathname.split("/").find((part) => part != "")
    );
  }
}

export { SalsaChilesVoter };
