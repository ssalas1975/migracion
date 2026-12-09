import IParticipant from "./IParticipant";

export default class Participant<T> implements IParticipant<T> {
  public id: string;
  public name: string;
  public extra?: T;

  constructor(id: string, name: string) {
    this.id = id;
    this.name = name;
  }
}

export { Participant };
