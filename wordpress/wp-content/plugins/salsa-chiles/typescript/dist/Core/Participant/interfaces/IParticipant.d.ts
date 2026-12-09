export default interface IParticipant<T = {}> {
    id: string;
    name: string;
    extra?: T;
}
export { IParticipant };
