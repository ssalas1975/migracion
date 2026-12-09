import IParticipant from "../../Core/Participant/interfaces/IParticipant";
import IParticipantDataProvider from "../../Core/Participant/interfaces/IParticipantDataProvider";
export default class MockedParticipantDataProvider implements IParticipantDataProvider<IParticipant> {
    /**
     * Gets current participant if available
     * @returns
     */
    getCurrentParticipant(): Promise<IParticipant>;
}
export { MockedParticipantDataProvider };
