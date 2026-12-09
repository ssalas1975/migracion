import IParticipant from "../../Core/Participant/interfaces/IParticipant";
import IParticipantDataProvider from "../../Core/Participant/interfaces/IParticipantDataProvider";
interface IGigyaCookie {
    uid: string;
    firstName: string;
    lastName: string;
}
export default class GigyaCookieParticipantDataProvider implements IParticipantDataProvider<IParticipant> {
    gigyaCookieName: string;
    /**
     * Gets current participant if available
     * @returns
     */
    getCurrentParticipant(): Promise<IParticipant>;
    /**
     * Gets gigya Cookie data
     * @returns
     */
    getGigyaCookie(): Promise<IGigyaCookie>;
}
export { GigyaCookieParticipantDataProvider };
