const loginForm = document.getElementById("login-form");
const errorMsg = document.getElementById("error-msg");
const successMsg = document.getElementById("success-Msg");
const btnSubmit = document.getElementById("btn-Submit");

btnSubmit.addEventListener("click", (e)=>{
    e.preventDefault();
    const email = loginForm.email.value;
    const password = loginForm.pwd.value;

    if (email === "test@gmail.com" && password === "test@123") {
        successMsg.classList.remove("visually-hiddden");
        errorMsg.classList.add("visually-hiddden");
    } else {
        successMsg.classList.add("visually-hiddden");
        successMsg.classList.remove("visually-hiddden");
    }

})