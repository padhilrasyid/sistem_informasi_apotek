function konfirmasiHapus(){

    return confirm(
        "Yakin ingin menghapus data?"
    );

}

function hitungTotal(){

    let harga =
    document.getElementById("harga").value;

    let jumlah =
    document.getElementById("jumlah").value;

    let total = harga * jumlah;

    document.getElementById("total").value =
    total;

}

document.addEventListener(
"keyup",
function(e){

    if(e.target.id === "cariObat"){

        let keyword =
        e.target.value.toLowerCase();

        let baris =
        document.querySelectorAll("table tr");

        baris.forEach(function(item,index){

            if(index === 0){
                return;
            }

            let text =
            item.innerText.toLowerCase();

            item.style.display =
            text.includes(keyword)
            ? ""
            : "none";

        });

    }

});

const obatSelect =
document.getElementById("obat");

if(obatSelect){

    obatSelect.addEventListener(
    "change",
    function(){

        let selected =
        this.options[this.selectedIndex];

        let harga =
        selected.getAttribute("data-harga");

        let stok =
        selected.getAttribute("data-stok");

        document.getElementById("harga").value =
        harga;

        document.getElementById("stok").value =
        stok;

    });

}

const jumlahInput =
document.getElementById("jumlah");

if(jumlahInput){

    jumlahInput.addEventListener(
    "input",
    function(){

        let harga =
        document.getElementById("harga").value;

        let jumlah =
        this.value;

        document.getElementById("total").value =
        harga * jumlah;

    });

}