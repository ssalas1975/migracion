import IVoteStorager from "../../Core/VoteStorager/IVoteStorager";
import IVoteStoragerData from "../../Core/VoteStorager/IVoteStoragerData";
export default class CookieVoteStorager implements IVoteStorager {
    userId: string;
    cookieName: string;
    constructor(userId: string);
    get(): Promise<IVoteStoragerData>;
    set(contestId: string, candidateId: string): Promise<void>;
    /**
     * Gets vocsc_vt cookie
     * @returns
     */
    readCookie(): Promise<IVoteStoragerData>;
}
export { CookieVoteStorager };
