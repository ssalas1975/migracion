import IParticipant from "./IParticipant";

export default interface IParticipantDataProvider<IParticipant> {
  getCurrentParticipant(): Promise<IParticipant>;
}

export { IParticipantDataProvider };
