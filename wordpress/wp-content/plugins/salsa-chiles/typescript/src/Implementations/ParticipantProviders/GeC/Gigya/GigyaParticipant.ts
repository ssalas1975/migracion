import Participant from "../../../../Core/Participant/interfaces/Participant";
import GigyaUserExtraData from "./GigyaUserData/GigyaUserExtraData";
import IGigyaUserData from "./GigyaUserData/IGigyaUserData";

export default class GigyaParticipant extends Participant<GigyaUserExtraData> {
  constructor(gigyaUserData: IGigyaUserData) {
    super(gigyaUserData.UID, gigyaUserData.nickname);
    this.extra = new GigyaUserExtraData();
    this.extra.gigyaData = gigyaUserData;
  }
}

export { GigyaParticipant };
