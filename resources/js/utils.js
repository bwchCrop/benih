export const elementExist = (element) => {
    if (typeof element !== "undefined" && element !== null) {
        return true;
    }
    return false;
};
