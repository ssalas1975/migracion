import IParticipant from "../../Core/Participant/interfaces/IParticipant";
import IParticipantDataProvider from "../../Core/Participant/interfaces/IParticipantDataProvider";

export default class EmptyParticipantDataProvider
  implements IParticipantDataProvider<IParticipant>
{
  /**
   * Gets current participant if available
   * @returns
   */
  async getCurrentParticipant(): Promise<IParticipant> {
    return null;
  }
}

export { EmptyParticipantDataProvider };
