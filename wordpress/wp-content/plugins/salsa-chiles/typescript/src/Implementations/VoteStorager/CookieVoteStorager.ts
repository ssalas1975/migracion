import IVoteStorager from "../../Core/VoteStorager/IVoteStorager";
import IVoteStoragerData from "../../Core/VoteStorager/IVoteStoragerData";

export default class CookieVoteStorager implements IVoteStorager {
  userId: string;
  cookieName: string = "vocsc_vt_";

  constructor(userId: string) {
    this.cookieName = this.cookieName + userId;
    this.userId = this.cookieName + userId;
  }

  get(): Promise<IVoteStoragerData> {
    return this.readCookie();
  }

  async set(contestId: string, candidateId: string) {
    let cookieData = await this.readCookie();
    cookieData.votes.push({ contestId: contestId, candidateId: candidateId });
    document.cookie =
      this.cookieName + "=" + JSON.stringify(cookieData) + ";path=/";
  }

  /**
   * Gets vocsc_vt cookie
   * @returns
   */
  async readCookie(): Promise<IVoteStoragerData> {
    var voteCookie = document.cookie.split(";").find((cookie) => {
      return cookie.includes(this.cookieName + "=");
    });

    if (!voteCookie) {
      return { votes: [] };
    }

    return JSON.parse(
      voteCookie.replace(this.cookieName + "=", "")
    ) as IVoteStoragerData;
  }
}

export { CookieVoteStorager };
