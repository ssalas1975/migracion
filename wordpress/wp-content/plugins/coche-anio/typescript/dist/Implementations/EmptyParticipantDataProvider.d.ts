import IParticipant from "../Core/Participant/interfaces/IParticipant";
import IParticipantDataProvider from "../Core/Participant/interfaces/IParticipantDataProvider";
export default class EmptyParticipantDataProvider implements IParticipantDataProvider {
    /**
     * Gets current participant if available
     * @returns
     */
    getCurrentParticipant(): Promise<IParticipant>;
}
export { EmptyParticipantDataProvider };
