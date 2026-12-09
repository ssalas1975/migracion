import IParticipant from "../../Core/Participant/interfaces/IParticipant";
import IParticipantDataProvider from "../../Core/Participant/interfaces/IParticipantDataProvider";
import Participant from "../../Core/Participant/interfaces/Participant";

interface IGigyaCookie {
  uid: string;
  firstName: string;
  lastName: string;
}

export default class GigyaCookieParticipantDataProvider
  implements IParticipantDataProvider<IParticipant>
{
  gigyaCookieName = "voc_uid";
  /**
   * Gets current participant if available
   * @returns
   */
  async getCurrentParticipant(): Promise<IParticipant> {
    const gigyaCookie: IGigyaCookie = await this.getGigyaCookie();

    if (gigyaCookie) {
      return new Participant(
        gigyaCookie.uid,
        gigyaCookie.firstName + " " + gigyaCookie.lastName
      );
    }

    return null;
  }

  /**
   * Gets gigya Cookie data
   * @returns
   */
  async getGigyaCookie(): Promise<IGigyaCookie> {
    var gigyaCookie = document.cookie.split(";").find((cookie) => {
      return cookie.includes(this.gigyaCookieName + "=");
    });

    if (!gigyaCookie) {
      return null;
    }

    return JSON.parse(
      decodeURIComponent(gigyaCookie.replace(this.gigyaCookieName + "=", ""))
    ) as IGigyaCookie;
  }
}

export { GigyaCookieParticipantDataProvider };
