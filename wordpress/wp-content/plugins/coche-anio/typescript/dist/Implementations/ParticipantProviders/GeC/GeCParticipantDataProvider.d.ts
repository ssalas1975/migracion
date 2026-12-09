import IParticipant from "../../../Core/Participant/interfaces/IParticipant";
import IParticipantDataProvider from "../../../Core/Participant/interfaces/IParticipantDataProvider";
import GigyaParticipant from "./Gigya/GigyaParticipant";
import IGigyaUserData from "./Gigya/GigyaUserData/IGigyaUserData";
export default class GeCParticipantDataProvider implements IParticipantDataProvider<GigyaParticipant> {
    gigyaProvider: IParticipantDataProvider<IParticipant>;
    endpoint: string;
    participant: GigyaParticipant;
    /**
     *
     * @param gigyaUserData
     */
    constructor(gigyaUserData: IGigyaUserData);
    /**
     * Gets current participant if available
     * @returns
     */
    getCurrentParticipant(): Promise<GigyaParticipant>;
    /**
     * Makes a remote login against API
     */
    login(): Promise<boolean>;
}
export { GeCParticipantDataProvider };
