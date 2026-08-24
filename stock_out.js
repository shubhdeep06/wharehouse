function showReason(){

    let reason = document.getElementById("reason").value;

    let box = document.getElementById("otherReasonBox");

    if(reason == "Other"){

        box.style.display = "block";

    }
    else{

        box.style.display = "none";

    }

}