// Inisialisasi AOS (Animate On Scroll)
document.addEventListener('DOMContentLoaded', function() {
    AOS.init({
        duration: 1000,
        once: true,
        offset: 100
    });
    
    // Inisialisasi semua chart
    initSalesChart();
    initMonthlyChart();
    initBrandChart();
    
    // Counter animation untuk statistik
    initCounterAnimation();
    
    // Navbar scroll effect
    initNavbarScroll();
});

// Chart 1: Main Sales Trend Chart
function initSalesChart() {
    const ctx = document.getElementById('salesChart').getContext('2d');
    
    // Data akan diambil dari PHP, untuk sementara kita gunakan data statis
    const salesData = {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
        datasets: [
            {
                label: 'Penjualan Aktual',
                data: [45, 52, 48, 60, 75, 85, 92, 88, 78, 95, 110, 125],
                backgroundColor: 'rgba(13, 110, 253, 0.2)',
                borderColor: 'rgba(13, 110, 253, 1)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: 'rgba(13, 110, 253, 1)',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7
            },
            {
                label: 'Target Penjualan',
                data: [40, 45, 50, 55, 60, 70, 80, 85, 90, 95, 100, 110],
                backgroundColor: 'rgba(255, 193, 7, 0.1)',
                borderColor: 'rgba(255, 193, 7, 1)',
                borderWidth: 2,
                borderDash: [5, 5],
                tension: 0.4,
                fill: false,
                pointBackgroundColor: 'rgba(255, 193, 7, 1)',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4
            }
        ]
    };
    
    new Chart(ctx, {
        type: 'line',
        data: salesData,
        options: getChartOptions('Trend Penjualan Tahunan 2025')
    });
}

// Chart 2: Monthly Performance Bar Chart
// GANTI fungsi initMonthlyChart() di script.js dengan:

function initMonthlyChart() {
    const ctx = document.getElementById('monthlyChart').getContext('2d');
    
    // Gunakan data kosong dulu, nanti diisi dari database
    const monthlyData = {
        labels: [], // Akan diisi dari database
        datasets: [{
            label: 'Unit Terjual',
            data: [], // Akan diisi dari database
            backgroundColor: [
                'rgba(13, 110, 253, 0.8)',
                'rgba(40, 167, 69, 0.8)',
                'rgba(255, 193, 7, 0.8)',
                'rgba(220, 53, 69, 0.8)',
                'rgba(111, 66, 193, 0.8)',
                'rgba(253, 126, 20, 0.8)'
            ],
            borderColor: [
                'rgba(13, 110, 253, 1)',
                'rgba(40, 167, 69, 1)',
                'rgba(255, 193, 7, 1)',
                'rgba(220, 53, 69, 1)',
                'rgba(111, 66, 193, 1)',
                'rgba(253, 126, 20, 1)'
            ],
            borderWidth: 2,
            borderRadius: 8,
            borderSkipped: false,
        }]
    };
    
    window.productChart = new Chart(ctx, {
        type: 'bar',
        data: monthlyData,
        options: getChartOptions('Penjualan per Model')
    });
}

// GANTI fungsi initBrandChart() di script.js dengan:

function initBrandChart() {
    const ctx = document.getElementById('brandChart').getContext('2d');
    
    // Gunakan data kosong dulu, nanti diisi dari database
    const brandChartData = {
        labels: [], // Akan diisi dari database
        datasets: [{
            data: [], // Akan diisi dari database
            backgroundColor: [
                'rgba(13, 110, 253, 0.8)',
                'rgba(40, 167, 69, 0.8)',
                'rgba(255, 193, 7, 0.8)',
                'rgba(220, 53, 69, 0.8)',
                'rgba(111, 66, 193, 0.8)'
            ],
            borderColor: [
                'rgba(13, 110, 253, 1)',
                'rgba(40, 167, 69, 1)',
                'rgba(255, 193, 7, 1)',
                'rgba(220, 53, 69, 1)',
                'rgba(111, 66, 193, 1)'
            ],
            borderWidth: 2,
            hoverOffset: 15
        }]
    };
    
    window.brandChart = new Chart(ctx, {
        type: 'doughnut',
        data: brandChartData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: 'white',
                        font: {
                            size: 12,
                            family: "'Poppins', sans-serif"
                        },
                        padding: 20
                    }
                },
                title: {
                    display: true,
                    text: 'Market Share Brand',
                    color: 'white',
                    font: {
                        size: 16,
                        weight: 'bold',
                        family: "'Poppins', sans-serif"
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: 'white',
                    bodyColor: 'white',
                    borderColor: 'rgba(255, 255, 255, 0.1)',
                    borderWidth: 1,
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = Math.round((value / total) * 100);
                            return `${label}: ${value} unit (${percentage}%)`;
                        }
                    }
                }
            },
            cutout: '50%',
            animation: {
                animateScale: true,
                animateRotate: true
            }
        }
    });
}

// Common chart options configuration
function getChartOptions(title) {
    return {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'top',
                labels: {
                    color: 'white',
                    font: {
                        size: 12,
                        family: "'Poppins', sans-serif"
                    },
                    padding: 20
                }
            },
            title: {
                display: true,
                text: title,
                color: 'white',
                font: {
                    size: 16,
                    weight: 'bold',
                    family: "'Poppins', sans-serif"
                },
                padding: {
                    bottom: 20
                }
            },
            tooltip: {
                mode: 'index',
                intersect: false,
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                titleColor: 'white',
                bodyColor: 'white',
                borderColor: 'rgba(255, 255, 255, 0.1)',
                borderWidth: 1,
                padding: 12,
                boxPadding: 6,
                usePointStyle: true
            }
        },
        scales: {
            x: {
                ticks: {
                    color: 'rgba(255, 255, 255, 0.8)',
                    font: {
                        family: "'Poppins', sans-serif"
                    }
                },
                grid: {
                    color: 'rgba(255, 255, 255, 0.1)',
                    drawBorder: false
                }
            },
            y: {
                ticks: {
                    color: 'rgba(255, 255, 255, 0.8)',
                    font: {
                        family: "'Poppins', sans-serif"
                    }
                },
                grid: {
                    color: 'rgba(255, 255, 255, 0.1)',
                    drawBorder: false
                },
                beginAtZero: true
            }
        },
        interaction: {
            mode: 'nearest',
            axis: 'x',
            intersect: false
        },
        animation: {
            duration: 1000,
            easing: 'easeOutQuart'
        },
        elements: {
            line: {
                tension: 0.4
            }
        }
    };
}

// ... kode yang ada sebelumnya ...

// Fungsi untuk mengambil data penjualan terbaru dari server
async function fetchUpdatedSalesData() {
    try {
        const response = await fetch('get_sales_data.php');
        const data = await response.json();
        
        if (data.success) {
            // Update chart dengan data baru
            updateAllCharts(data);
            
            // Update counter
            updateCounters(data.total_sales);
        }
    } catch (error) {
        console.error('Error fetching sales data:', error);
    }
}

// Fungsi untuk update semua chart
function updateAllCharts(data) {
    // Update Main Sales Chart
    const salesChart = Chart.getChart('salesChart');
    if (salesChart) {
        salesChart.data.datasets[0].data = data.sales_actual;
        salesChart.data.datasets[1].data = data.sales_target;
        salesChart.update();
    }
    
    // Update Product Sales Chart
    const productChart = Chart.getChart('monthlyChart');
    if (productChart) {
        productChart.data.datasets[0].data = data.product_sales.map(p => p.sales_count);
        productChart.update();
    }
    
    // Update Brand Chart
    const brandChart = Chart.getChart('brandChart');
    if (brandChart) {
        brandChart.data.datasets[0].data = data.brand_sales.map(b => b.sales_count);
        brandChart.update();
    }
}

// Fungsi update counter
function updateCounters(totalSales) {
    const counterElement = document.querySelector('.counter[data-target="5000"]');
    if (counterElement) {
        const current = parseInt(counterElement.textContent);
        if (totalSales > current) {
            counterElement.setAttribute('data-target', totalSales);
            counterElement.textContent = totalSales;
        }
    }
}

// Panggil fetchUpdatedSalesData saat form berhasil dikirim
document.addEventListener("DOMContentLoaded", function () {
    // ... kode yang ada sebelumnya ...

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        // ... kode yang ada sebelumnya ...

        fetch("submit_contact.php", {
            method: "POST",
            body: formData,
        })
        .then((res) => res.json())
        .then((data) => {
            // ... kode yang ada sebelumnya ...

            if (data.success && data.sales_updated) {
                // Ambil data penjualan terbaru setelah submit
                setTimeout(() => {
                    fetchUpdatedSalesData();
                }, 1000);
            }
        })
        .catch((err) => {
            // ... kode yang ada sebelumnya ...
        });
    });
});

// ... kode yang ada sesudahnya ...

// Counter animation untuk statistik
function initCounterAnimation() {
    const counters = document.querySelectorAll('.counter');
    const speed = 200;
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const target = +entry.target.getAttribute('data-target');
                const count = +entry.target.innerText;
                const inc = target / speed;
                
                if (count < target) {
                    entry.target.innerText = Math.ceil(count + inc);
                    setTimeout(() => initCounterAnimation(), 1);
                } else {
                    entry.target.innerText = target;
                }
            }
        });
    });
    
    counters.forEach(counter => {
        observer.observe(counter);
    });
}

// Navbar scroll effect
function initNavbarScroll() {
    const navbar = document.querySelector('.navbar');
    
    window.addEventListener('scroll', function() {
        if (window.scrollY > 100) {
            navbar.classList.add('navbar-scrolled');
        } else {
            navbar.classList.remove('navbar-scrolled');
        }
    });
}

// Smooth scrolling untuk anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        
        const targetId = this.getAttribute('href');
        if (targetId === '#') return;
        
        const targetElement = document.querySelector(targetId);
        if (targetElement) {
            window.scrollTo({
                top: targetElement.offsetTop - 80,
                behavior: 'smooth'
            });
        }
    });
});

// Chart resize handler untuk responsivitas
let resizeTimeout;
window.addEventListener('resize', function() {
    clearTimeout(resizeTimeout);
    resizeTimeout = setTimeout(function() {
        // Charts akan otomatis resize karena responsive: true
        console.log('Charts diresize untuk desain responsif');
    }, 250);
});
