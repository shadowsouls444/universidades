let universidades = [];

document.getElementById('btnBuscar').addEventListener('click', async () => {

    const pais = document.getElementById('pais').value;

    if (!pais) return alert("Selecciona un país");

    const response = await fetch(`http://universities.hipolabs.com/search?country=${pais}`);
    const data = await response.json();

    universidades = data;

    let html = "";

    data.forEach(u => {
        html += `
        <div class="card p-2 mb-2">
            <h5>${u.name}</h5>
            <small>${u.domains}</small><br>
        </div>`;
    });

    document.getElementById('lista').innerHTML = html;
});

document.getElementById('btnPDF').addEventListener('click', async () => {

    const pais = document.getElementById('pais').value;

    const { jsPDF } = window.jspdf;
    const documento = new jsPDF();

    const fecha = new Date();

    const fechaFormateada = fecha.toLocaleDateString();
    const horaFormateada = fecha.toLocaleTimeString();

    documento.setFontSize(14);
    documento.text(`Reporte de Universidades`, 10, 10);

    documento.setFontSize(11);
    documento.text(`País: ${pais}`, 10, 20);
    documento.text(`Fecha: ${fechaFormateada}`, 10, 28);
    documento.text(`Hora: ${horaFormateada}`, 10, 36);

    documento.line(10, 40, 200, 40);

    let y = 50;

    universidades.forEach(u => {
        documento.text(`- ${u.name}`, 10, y);
        y += 8;
    });

    const base64 = documento.output('datauristring').split(',')[1];

    const response = await fetch('http://localhost/universidades_back/api/save-pdf.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            pais: pais,
            archivoBase64: base64
        })
    });

    const data = await response.json();

    documento.save(`universidades_${pais}.pdf`);
    alert('PDF generado y enviado correctamente');
});

document.getElementById('btnCargarPDFs').addEventListener('click', async () => {

    const response = await fetch('http://localhost/universidades_back/api/get-pdf.php', {
        method: 'GET'
    });

    const data = await response.json();

    if(data.length == 0){
        alert("No hay datos")
    }

    let html = "";

    data.forEach(pdf => {
        html += `
        <div class="card p-2 mb-2">
            <b>${pdf.pais}</b><br>
            <a href="${pdf.ruta_archivo}" target="_blank">Ver PDF</a>
        </div>`;
    });

    document.getElementById('misPDFs').innerHTML = html;
});