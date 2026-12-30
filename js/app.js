document.querySelector("form").addEventListener("submit",function(e){

    let telefono=document.querySelector("input[name='telefono']").value;

    if(telefono.length<8){

        alert("Ingrese un número telefónico válido.");

        e.preventDefault();

    }

});