/* ===========================
   AMIGURUMIS - calculador.js
   =========================== */

function calcularPrecio() {
    const horas = parseFloat(document.getElementById('horas').value) || 0;
    const valorHora = parseFloat(document.getElementById('valor_hora').value) || 0;
    const costoMateriales = parseFloat(document.getElementById('costo_materiales').value) || 0;

    const costoTotal = (horas * valorHora) + costoMateriales;
    const precioSugerido = costoTotal * 2;

    document.getElementById('costo_estimado').textContent = '$' + costoTotal.toFixed(2);
    document.getElementById('precio_sugerido').textContent = '$' + precioSugerido.toFixed(2);
    document.getElementById('precio_venta').value = precioSugerido.toFixed(2);
}
