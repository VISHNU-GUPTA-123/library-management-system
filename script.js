function login(){

let role=document.getElementById("role").value;
let user=document.getElementById("user").value;
let pass=document.getElementById("pass").value;

if(role==="admin" && user==="admin" && pass==="1234"){

alert("Admin Login Successful");
window.location.href="admin-home.html";

}

else if(role==="user" && user==="user" && pass==="1234"){

alert("User Login Successful");
window.location.href="user-home.html";

}

else{

alert("Invalid Login");

}

}