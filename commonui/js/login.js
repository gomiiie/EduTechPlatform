function setMessage(id, message) {
    const box = document.getElementById(id);
    box.innerHTML = message;
    box.style.color = "red";
    box.style.fontSize = "0.85rem";
}

function isInstructor() {
    return document.getElementById("userTypeSelect").value == "Instructor";
}

function validSelect() {
    const userType = document.getElementById("userTypeSelect").value;
    const typeE = document.getElementById("typeError");
    if (userType == ""){
        typeE.innerHTML = "Please select a user type";
        return false;
    }
    typeE.innerHTML = "";
    return true;
}

function validEmail() {
    const email = document.getElementById("emailBox").value.trim();
    if (email == "") {
        setMessage("emailError", "Email cannot be empty");
        return false;
    }
    if (isInstructor()) {
        if (email !== email.toLowerCase()) {
            setMessage("emailError", "Email must be in lowercase letters");
            return false;
        }
        if (!/^[a-z0-9._-]+@[a-z0-9-]+\.[a-z]{3,}$/.test(email)) {
            setMessage("emailError", "Enter a valid email address (e.g. lipu@email.com)");
            return false;
        }
    } else if (!email.includes("@") || !email.includes(".com")) {
        setMessage("emailError", "Email must contain @ .com domain");
        return false;
    }
    setMessage("emailError", "");
    return true;
}

function validPW() {
    const pw = document.getElementById("pwBox").value;
    if (pw == "") {
        setMessage("pwError", "Password cannot be empty");
        return false;
    }
    if (pw.length < 8) {
        setMessage("pwError", "Password must be at least 8 characters");
        return false;
    }
    if (isInstructor() && (!/[a-z]/.test(pw) || !/[A-Z]/.test(pw) || !/[0-9]/.test(pw) || !/[^A-Za-z0-9]/.test(pw))) {
        setMessage("pwError", "Use 1 lowercase, 1 uppercase, 1 number and 1 special character");
        return false;
    }
    setMessage("pwError", "");
    return true;
}

function validateForm() {
    let flag = true;
    if (!validSelect()) flag = false;
    if (!validEmail()) flag = false;
    if (!validPW()) flag = false;

    return flag;

}

document.getElementById("userTypeSelect").addEventListener("change", validSelect);
document.getElementById("emailBox").addEventListener("keyup", validEmail);
document.getElementById("pwBox").addEventListener("keyup", validPW);

