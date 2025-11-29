function validateForm() {
    let name = document.getElementById("name").value;
    let email = document.getElementById("email").value;
    let phone = document.getElementById("phone").value;
    let gender = document.getElementById("gender").value;
    let dob = document.getElementById("dob").value;
    let address = document.getElementById("address").value;

    if (name === "" || email === "" || phone === "" || gender === "" || dob === "" || address === "") {
        alert("All fields are required!");
        return false;
    }

    if (phone.length !== 10 || isNaN(phone)) {
        alert("Enter valid 10-digit mobile number!");
        return false;
    }

    return true;
}
