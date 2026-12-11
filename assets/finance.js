import {
    Chart,
    BarController,
    BarElement,
    CategoryScale,
    LinearScale,
    Tooltip,
    Legend
} from 'chart.js';

Chart.register(
    BarController,
    BarElement,
    CategoryScale,
    LinearScale,
    Tooltip,
    Legend
);
const table = document.getElementById("table-financial-results");
const labels = [];
const quantities = [];
function calculate() {
    let totalGeneral = 0;

    table.querySelectorAll("tbody tr").forEach((line) => {
        const price = parseFloat(line.querySelector(".menu-price").textContent) || 0;
        const quantity = parseFloat(line.querySelector(".menus-quantity").textContent) || 0;
        const totalLine = price * quantity;
        const name = line.querySelector(".menu-name").textContent;
        labels.push(name);
        quantities.push(quantity);
        line.querySelector(".menu-result").textContent = `${totalLine.toFixed(2)} €`;
        totalGeneral += totalLine;
    });

    document.getElementById("financial-total").textContent = `${totalGeneral.toFixed(2)} €`;
}

table.addEventListener("input", calculate);
calculate();


console.log(Chart);

const canvas = document.getElementById('financialChart');

if (canvas) {
    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Nombre de menus',
                data: quantities
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
}
