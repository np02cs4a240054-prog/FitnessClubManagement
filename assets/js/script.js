function checkMembership(){
    let email = document.getElementById("email").value;
    if(email.trim() === ''){
        document.getElementById("result").innerHTML = "<span class='expired'>Enter email</span>";
        return;
    }
    fetch("../ajax/check_membership.php?email="+encodeURIComponent(email))
    .then(res => res.text())
    .then(data => document.getElementById("result").innerHTML = data);
}

function searchMembers(){
    let type = document.getElementById("type").value;
    let expiry = document.getElementById("expiry").value;

    fetch("../ajax/search_members.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: "type="+encodeURIComponent(type)+"&expiry="+encodeURIComponent(expiry)
    })
    .then(res => res.text())
    .then(data => document.getElementById("searchResult").innerHTML = data);
}
