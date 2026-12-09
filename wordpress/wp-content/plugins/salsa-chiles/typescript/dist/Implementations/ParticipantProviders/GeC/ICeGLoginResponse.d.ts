export default interface ICeGLoginResponse {
    token: string;
    user: {
        name: string;
        date: Date;
        active: boolean;
        id: number;
    };
}
export { ICeGLoginResponse };
