function openDept(id,btn){
    document.querySelectorAll('.tab-content')
    .forEach(d=>d.style.display='none');

    document.getElementById(id).style.display='block';

    document.querySelectorAll('.tabs button')
    .forEach(b=>b.classList.remove('active'));

    btn.classList.add('active');
}

document.getElementById("admissionForm")
.addEventListener("submit",function(e){
    e.preventDefault();
    alert("Application Submitted Successfully!");
});
