import IParticipant from "../../Core/Participant/interfaces/IParticipant";
import IParticipantDataProvider from "../../Core/Participant/interfaces/IParticipantDataProvider";
import GigyaCookieParticipantDataProvider from "./GigyaCookieParticipantDataProvider";
import GigyaParticipant from "./GeC/Gigya/GigyaParticipant";
import IGigyaUserData from "./GeC/Gigya/GigyaUserData/IGigyaUserData";
import ICeGLoginResponse from "./GeC/Gigya/GigyaUserData/ICeGUserData";

export default class GeCParticipantDataProvider
  implements IParticipantDataProvider<GigyaParticipant>
{
  gigyaProvider: IParticipantDataProvider<IParticipant> =
    new GigyaCookieParticipantDataProvider();

  endpoint: string = "/wp-json/vocce/v1/login";

  participant: GigyaParticipant;

  /**
   *
   * @param gigyaUserData
   */
  constructor(gigyaUserData: IGigyaUserData) {
    this.participant = new GigyaParticipant(gigyaUserData);
  }

  /**
   * Gets current participant if available
   * @returns
   */
  async getCurrentParticipant(): Promise<GigyaParticipant> {
    //If already logedIn
    if (
      this.participant.extra.gecData &&
      this.participant.extra.gecData.token
    ) {
      return this.participant;
    }

    var participant: IParticipant =
      await this.gigyaProvider.getCurrentParticipant();
    if (participant) {
      if (await this.login()) {
        return this.participant;
      }
    }

    return null;
  }

  /**
   * Makes a remote login against API
   */
  async login(): Promise<boolean> {
    const response = await fetch(this.getEndpointPath() + this.endpoint, {
      method: "POST",
      body: JSON.stringify({
        uid: this.participant.id,
        email: this.participant.extra.gigyaData.email,
        nickname: this.participant.extra.gigyaData.nickname,
      }),
      headers: { "Content-type": "application/json; charset=UTF-8" },
    });

    if (response.ok) {
      const data = await response.json();
      let loginResponse = data as ICeGLoginResponse;
      if (loginResponse) {
        this.participant.extra.gecData = loginResponse;
        return true;
      }
    }

    return false;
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

export { GeCParticipantDataProvider };
