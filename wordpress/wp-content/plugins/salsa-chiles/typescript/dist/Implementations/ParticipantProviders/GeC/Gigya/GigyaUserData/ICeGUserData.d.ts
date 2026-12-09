export default interface ICeGUserData {
    token: string;
    user: {
        name: string;
        date_created: string;
        active: boolean;
        id: number;
    };
}
export { ICeGUserData };
