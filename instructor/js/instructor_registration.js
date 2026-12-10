const takenUsernames = ["admin", "instructor", "teacher", "customer_support"];


function setMessage(id, message) {
  let box = document.getElementById(id + "_error");
  box.innerHTML = message;
  box.style.color = "red";
  box.style.fontSize = "0.85rem";
}



function validateEmail() {
  let email = document.getElementById("email").value.trim(); 
  if (email == "") {
    setMessage("email", "Email cannot be empty");
    return false;
  }
  if (email !== email.toLowerCase()) {
    setMessage("email", "Email must be in lowercase letters");
    return false;
  }
  if (!/^[a-z0-9._-]+@[a-z0-9-]+\.[a-z]{3,}$/.test(email)) {
    setMessage("email", "Enter a valid email address (e.g. lipu@email.com)");
    return false;
  }
  setMessage("email", "");
  return true;
}

function validateUsername() {
  let username = document.getElementById("username").value.trim();
  if (username == "") {
    setMessage("username", "Username cannot be empty");
    return false;
  }
  if (username.length < 4 || username.length > 20) {
    setMessage("username", "Username must be 4 to 20 characters");
    return false;
  }
  if (!/^[A-Za-z][A-Za-z0-9_]*$/.test(username)) {
    setMessage("username", "Username must start with a letter and use only letters, numbers and _");
    return false;
  }
  for (let i = 0; i < takenUsernames.length; i++) {
    if (takenUsernames[i] === username.toLowerCase()) {
      setMessage("username", "This username is already taken");
      return false;
    }
  }
  setMessage("username", "");
  return true;
}

function validatePassword() {
  let password = document.getElementById("password").value;
  let username = document.getElementById("username").value.trim().toLowerCase();
  if (password == "") {
    setMessage("password", "Password cannot be empty");
    return false;
  }
  if (password.length < 8) {
    setMessage("password", "Password is too weak: use at least 8 characters");
    return false;
  }
  if (!/[a-z]/.test(password) || !/[A-Z]/.test(password) || !/[0-9]/.test(password) || !/[^A-Za-z0-9]/.test(password)) {
    setMessage("password", "Password is too weak: use 1 lowercase, 1 uppercase, 1 number and 1 special character");
    return false;
  }
  if (username != "" && password.toLowerCase().indexOf(username) !== -1) {
    setMessage("password", "Password must not contain your username");
    return false;
  }
  setMessage("password", "");
  return true;
}

function validateConfirmPassword() {
  let password = document.getElementById("password").value;
  let confirm = document.getElementById("confirm_password").value;
  if (confirm == "") {
    setMessage("confirm_password", "Please confirm your password");
    return false;
  }
  if (password !== confirm) {
    setMessage("confirm_password", "Passwords do not match");
    return false;
  }
  setMessage("confirm_password", "");
  return true;
}


function passwordChanged() { // When the password changes, check the confirm box again
  validatePassword();
  if (document.getElementById("confirm_password").value != "") {
    validateConfirmPassword();
  }
}





// Personal details TextField

function validateName() {
  let name = document.getElementById("name").value.trim();
  if (name == "") {
    setMessage("name", "Full name cannot be empty");
    return false;
  }
  if (!/^[A-Za-z. ]+$/.test(name)) {
    setMessage("name", "Name should contain only letters");
    return false;
  }
  setMessage("name", "");
  return true;
}


function validateDob() {
  let dob = document.getElementById("dob").value;
  if (dob == "") {
    setMessage("dob", "");
    return true;
  }
  let year = Number(dob.slice(0, 4));
  if (year < 1940) {
    setMessage("dob", "Enter a valid date of birth");
    return false;
  }
  if (year > 2008) {
    setMessage("dob", "Instructor must be at least 18 years old");
    return false;
  }
  setMessage("dob", "");
  return true;
}


function validatePhone() {
  let phone = document.getElementById("phone").value.trim();
  if (phone == "") {
    setMessage("phone", "");
    return true;
  }
  if (!/^\+880 1[0-9]+$/.test(phone)) {
    setMessage("phone", "Phone must be like +880 1XXXXXXXXX (digits only after +880 1)");
    return false;
  }
  if (phone.length < 15 || phone.length > 17) {
    setMessage("phone", "Phone must have to 15 digits in total");
    return false;
  }
  setMessage("phone", "");
  return true;
}

// Function to validate Letters or not for many fields 
function validateLetters(id, label) {
  let value = document.getElementById(id).value.trim();
  if (value != "" && !/^[A-Za-z .,&-]+$/.test(value)) {
    setMessage(id, label + " should contain only letters");
    return false;
  }
  setMessage(id, "");
  return true;
}


function validateAddress(id) {
  let address = document.getElementById(id).value.trim();
  if (address != "" && address.length < 10) {
    setMessage(id, "Address must be at least 10 characters");
    return false;
  }
  if (address.length > 200) {
    setMessage(id, "Address must not be more than 200 characters");
    return false;
  }
  setMessage(id, "");
  return true;
}

function validatePresentAddress() {
  return validateAddress("present_address");
}

function validatePermanentAddress() {
  return validateAddress("permanent_address");
}





// Documents TextField

function validatePortfolio() {
  let link = document.getElementById("portfolio").value.trim();
  if (link != "" && !/^https?:\/\/[A-Za-z0-9.-]+\.[A-Za-z]{2,}(\/.*)?$/.test(link)) {
    setMessage("portfolio", "Enter a valid link starting with http:// or https://");
    return false;
  }
  setMessage("portfolio", "");
  return true;
}


function validateFile(id, label, pattern, message) {
  let file = document.getElementById(id).value;
  if (file == "") {
    setMessage(id, label + " is required");
    return false;
  }
  if (!pattern.test(file)) { //pattern parameter to match specific regex
    setMessage(id, message);
    return false;
  }
  setMessage(id, "");
  return true;
}

function validateCv() {
  return validateFile("cv", "CV", /\.(pdf|doc|docx)$/i, "CV must be a PDF or Word file");
}

function validateCertificate() {
  return validateFile("certificate", "Certificate", /\.(doc|docx|pdf|jpg|jpeg|png|HEIC)$/i, "Certificate must be a PDF,DOCX, DOC, JPG or PNG or HEIC file");
}
//vaalidate is the check box is filled or not 
function validateTerms() {
  if (!document.getElementById("terms").checked) {
    setMessage("terms", "You must agree to the Terms and Conditions");
    return false;
  }
  setMessage("terms", "");
  return true;
}




const fields = [ 
  { id: "email", check: validateEmail }, //property -> id: go the element , check: check function
  { id: "username", check: validateUsername },
  { id: "password", check: validatePassword },
  { id: "confirm_password", check: validateConfirmPassword },
  { id: "name", check: validateName },
  { id: "dob", check: validateDob },
  { id: "phone", check: validatePhone },
  { id: "present_address", check: validatePresentAddress },
  { id: "permanent_address", check: validatePermanentAddress },
  { id: "portfolio", check: validatePortfolio },
  { id: "cv", check: validateCv },
  { id: "certificate", check: validateCertificate },
  { id: "terms", check: validateTerms }
];


function validateForm() {
  let errors = 0;
  for (let i = 0; i < fields.length; i++) {
    if (!fields[i].check()) { 
      errors++;
    }
  }

  let message = document.getElementById("form_message");
  if (errors > 0) {
    console.log("Registration errors: " + errors); 
    message.innerHTML = "Please fix the " + errors + " error(s) shown above.";
    message.style.color = "red";
    return false;
  }

  console.log("Registration is valid");
  message.innerHTML = "Registration Successful!";
  message.style.color = "green";
  return true;
}


function clearMessages() {
  for (let i = 0; i < fields.length; i++) {
    setMessage(fields[i].id, ""); 
  }
  document.getElementById("form_message").innerHTML = "";
}



//Events

document.getElementById("registration_form").onsubmit = validateForm; 
document.getElementById("clear_btn").onclick = clearMessages;


for (let i = 0; i < fields.length; i++) {
  document.getElementById(fields[i].id).onchange = fields[i].check; 
}
document.getElementById("password").onchange = passwordChanged;
