import Participant from "../../../../Core/Participant/interfaces/Participant";
import GigyaUserExtraData from "./GigyaUserData/GigyaUserExtraData";
import IGigyaUserData from "./GigyaUserData/IGigyaUserData";
export default class GigyaParticipant extends Participant<GigyaUserExtraData> {
    constructor(gigyaUserData: IGigyaUserData);
}
export { GigyaParticipant };
