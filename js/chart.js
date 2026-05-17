export const generateCashFlowChart = async () => {
    const res = await fetch('/cash-application/api/get-cash-flow-year.php');
    const data = await res.json();

    const ctx = document.querySelector('#cashFlowChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: data.labels,
            datasets: [
                {
                    label: 'Kas Masuk',
                    data: data.masuk,
                    backgroundColor: '#10B981',
                    borderColor: '#10B981'
                },
                {
                    label: 'Kas Keluar',
                    data: data.keluar,
                    backgroundColor: '#EF4444',
                    borderColor: '#EF4444'
                } 
            ]
        },
        options: {
            responsive: true, 
            maintainAspectRatio: false, 
            plugins : {
                legend : {
                    labels : {
                        usePointStyle : true 
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
};

export const generatePaymentStatusChart = async () => {
    const res = await fetch('/cash-application/api/get-payment-status-chart.php');
    const data = await res.json();

    const ctx = document.querySelector('#paymentStatusChart');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Lunas', 'Sebagian Bayar', 'Belum Bayar'],
            datasets: [{
                data: [
                    data.lunas,
                    data.sebagian,
                    data.belum
                ],
                backgroundColor: [
                    '#10B981', 
                    '#F59E0B', 
                    '#EF4444'  
                ],
                borderColor: '#ffffff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true
                    }
                }
            }
        }
    });
};
