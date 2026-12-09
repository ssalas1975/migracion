import IParticipant from "./IParticipant";
export default class Participant<T> implements IParticipant<T> {
    id: string;
    name: string;
    extra?: T;
    constructor(id: string, name: string);
}
export { Participant };
