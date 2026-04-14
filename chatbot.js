// Create chatbot button
let chatBtn = document.createElement("div");
chatBtn.innerHTML = "ChatBot";
chatBtn.style.fontWeight = "bold";
chatBtn.style.fontFamily = "Arial";
chatBtn.style.position = "fixed";
chatBtn.style.bottom = "20px";
chatBtn.style.right = "20px";
chatBtn.style.width = "80px";
chatBtn.style.height = "80px";
chatBtn.style.background = "#007bff";
chatBtn.style.color = "gold";
chatBtn.style.display = "flex";
chatBtn.style.alignItems = "center";
chatBtn.style.justifyContent = "center";
chatBtn.style.borderRadius = "50%";
chatBtn.style.cursor = "pointer";
chatBtn.style.fontSize = "18px";
chatBtn.style.zIndex = "999999";

document.body.appendChild(chatBtn);


// Create chat window
let chatBox = document.createElement("div");
chatBox.style.position = "fixed";
chatBox.style.bottom = "110px";
chatBox.style.right = "20px";
chatBox.style.width = "380px";
chatBox.style.height = "500px";
chatBox.style.background = "#f1f3f6";
chatBox.style.borderRadius = "12px";
chatBox.style.boxShadow = "0 10px 30px rgba(0,0,0,0.2)";
chatBox.style.display = "none";
chatBox.style.flexDirection = "column";
chatBox.style.zIndex = "999999";

chatBox.innerHTML = `

<!-- Header -->
<div style="
background:#1877f2;
color:white;
padding:12px;
font-weight:600;
border-radius:12px 12px 0 0;
display:flex;
justify-content:space-between;
align-items:center;
">

<span> Hospital Assistant </span>

<span id="closeChat" style="
cursor:pointer;
font-size:18px;
font-weight:bold;
">X</span>

</div>

<!-- Chat content -->
<div id="chatContent" style="
flex:1;
padding:15px;
overflow-y:auto;
background:#eef1f5;
display:flex;
flex-direction:column;
gap:8px;
font-size:14px;
"></div>

<!-- Input area -->
<div style="
display:flex;
border-top:1px solid #ddd;
background:white;
">

<input id="chatInput"
type="text"
placeholder="Type your message..."
style="
flex:1;
border:none;
padding:12px;
font-size:14px;
outline:none;
">

<button id="sendBtn"
style="
background:#1877f2;
color:white;
border:none;
padding:12px 18px;
cursor:pointer;
font-weight:bold;
font-size:16px;
">
send
</button>

</div>
`;

document.body.appendChild(chatBox);


// Toggle chatbot
chatBtn.onclick = function(){

if(chatBox.style.display === "none"){
chatBox.style.display = "flex";
setTimeout(()=>document.getElementById("chatInput").focus(),100);
}else{
chatBox.style.display = "none";
}

};


// Close button
document.addEventListener("click",function(e){
if(e.target && e.target.id === "closeChat"){
chatBox.style.display = "none";
}
});


// Get elements
let input = document.getElementById("chatInput");
let content = document.getElementById("chatContent");
let sendBtn = document.getElementById("sendBtn");


// Add message bubble
function addMessage(text,type){

let message = document.createElement("div");

message.style.maxWidth = "70%";
message.style.padding = "10px 14px";
message.style.borderRadius = "18px";
message.style.fontSize = "14px";
message.style.lineHeight = "1.4";
message.style.wordWrap = "break-word";
message.style.boxShadow = "0 2px 6px rgba(0,0,0,0.1)";

if(type === "user"){

message.style.background = "#1877f2";
message.style.color = "white";
message.style.marginLeft = "auto";
message.style.borderBottomRightRadius = "5px";

}else{

message.style.background = "white";
message.style.color = "#333";
message.style.marginRight = "auto";
message.style.borderBottomLeftRadius = "5px";

}

message.innerText = text;

content.appendChild(message);

content.scrollTop = content.scrollHeight;

}


// Welcome message
setTimeout(function(){
addMessage("Hi, I am your Hospital Assistant Chatbot. How can I help you today?","bot");
},300);


// Send message
function sendMessage(){

let userText = input.value.trim().toLowerCase();

if(userText === "") return;

addMessage(userText,"user");

let response = "Sorry, I didn't understand. Please ask about appointment, doctor, admin, patient or contact.";

if(userText.includes("appointment") || userText.includes("book") || userText.includes("register")){
response = "To book an appointment please go to Patient Login and register.";
}

else if(userText.includes("doctor")){
response = "Doctors can login using the Doctors Login section.";
}

else if(userText.includes("admin")){
response = "Admin login is available on the homepage.";
}

else if(userText.includes("patient")){
response = "Patients can register and book appointments through Patient Login.";
}

else if(userText.includes("contact") || userText.includes("phone") || userText.includes("email")){
response = "Please check the Contact page for hospital phone number and email.";
}

else if(userText.includes("hi") || userText.includes("hello")){
response = "Hello! How can I assist you today?";
}

else if(userText.includes("thank you")){
response = "It's my pleasure to help you.";
}

else if(userText.includes("i")){
response = "You can go to Medicine Assist to know about the tablet based on your symptoms.";
}

else if(userText.includes("tablet")){
response = "You can go to Pharma GUide to know about the tablet.";
}

// Bot reply
setTimeout(function(){
addMessage(response,"bot");
},500);

input.value="";

}


// Send button click
sendBtn.addEventListener("click",sendMessage);


// Enter key support
input.addEventListener("keypress",function(e){
if(e.key === "Enter"){
sendMessage();
}
});