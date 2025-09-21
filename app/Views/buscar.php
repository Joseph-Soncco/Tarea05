<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscador de Superhéroes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        body {
            background-color: #3498db;
            padding: 20px;
        }
        
        .hero-card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 15px;
            padding: 10px;
        }
        
        .search-container {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .attribute-badge {
            background-color: #3498db;
            color: white;
            padding: 3px 8px;
            margin: 2px;
            display: inline-block;
        }
        
        .power-badge {
            background-color: #e74c3c;
            color: white;
            padding: 3px 8px;
            margin: 2px;
            display: inline-block;
        }
        
        .loading {
            display: none;
            text-align: center;
            padding: 20px;
            color: white;
        }
        
        .error-message {
            background: #ff6b6b;
            color: white;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
            display: none;
        }
        
        .no-results {
            text-align: center;
            padding: 20px;
            background-color: white;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1 class="text-center text-white mb-4">Buscador de Superhéroes</h1>
                
                <div class="search-container">
                    <form id="searchForm">
                        <div class="row mb-3">
                            <div class="col-md-9">
                                <input type="text" class="form-control" id="searchInput" 
                                       placeholder="Buscar superhéroe por nombre..." required>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary w-100">Buscar</button>
                            </div>
                        </div>
                    </form>
                </div>
                
                <div id="loading" class="loading">
                    <p>Buscando superhéroes...</p>
                </div>
                
                <div id="errorMessage" class="error-message"></div>
                
                <div id="results" class="row"></div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const searchForm = document.getElementById('searchForm');
        const searchInput = document.getElementById('searchInput');
        const loading = document.getElementById('loading');
        const errorMessage = document.getElementById('errorMessage');
        const results = document.getElementById('results');
        
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            searchHeroes();
        });
        
        function searchHeroes() {
            const searchTerm = searchInput.value.trim();
            
            if (!searchTerm) {
                showError('Por favor, ingresa un término de búsqueda');
                return;
            }
            
            loading.style.display = 'block';
            errorMessage.style.display = 'none';
            results.innerHTML = '';
            
            fetch(`<?= base_url('hero/search') ?>?q=${encodeURIComponent(searchTerm)}`)
                .then(response => response.json())
                .then(data => {
                    loading.style.display = 'none';
                    
                    if (data.status === 'success') {
                        displayResults(data.data);
                    } else {
                        showError(data.message || 'Error en la búsqueda');
                    }
                })
                .catch(error => {
                    loading.style.display = 'none';
                    showError('Error de conexión. Por favor, intenta de nuevo.');
                    console.error('Error:', error);
                });
        }
        
        function displayResults(heroes) {
            if (heroes.length === 0) {
                results.innerHTML = `
                    <div class="col-12">
                        <div class="no-results">
                            <h4>No se encontraron superhéroes</h4>
                            <p>Intenta con otro término de búsqueda</p>
                        </div>
                    </div>
                `;
                return;
            }
            
            let htmlContent = '';
            
            heroes.forEach(hero => {
                htmlContent += `
                    <div class="col-md-6">
                        <div class="hero-card">
                            <h4>${hero.superhero_name || 'N/A'}</h4>
                            
                            <p>
                                <b>Nombre:</b> ${hero.full_name || 'N/A'}<br>
                                <b>Género:</b> ${hero.gender || 'N/A'}<br>
                                <b>Raza:</b> ${hero.race || 'N/A'}<br>
                                <b>Editorial:</b> ${hero.publisher_name || 'N/A'}
                            </p>
                `;
                
                if (hero.attributes && hero.attributes.length > 0) {
                    htmlContent += `<div class="mb-2"><b>Atributos:</b><br>`;
                    hero.attributes.forEach(attr => {
                        htmlContent += `<span class="attribute-badge">${attr.attribute_name}: ${attr.attribute_value}</span> `;
                    });
                    htmlContent += `</div>`;
                }
                
                if (hero.powers && hero.powers.length > 0) {
                    htmlContent += `<div class="mb-2"><b>Poderes:</b><br>`;
                    hero.powers.forEach(power => {
                        htmlContent += `<span class="power-badge">${power.power_name}</span> `;
                    });
                    htmlContent += `</div>`;
                }
                
                if (hero.powers && hero.powers.length > 0) {
                    htmlContent += `
                        <button class="btn btn-danger btn-sm" onclick="generatePDF(${hero.id})">
                            Descargar PDF de poderes
                        </button>
                    `;
                }
                
                htmlContent += `</div></div>`;
            });
            
            results.innerHTML = htmlContent;
        }
        
        function generatePDF(heroId) {
            fetch(`<?= base_url('hero/powers') ?>/${heroId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        createPDF(data.data);
                    } else {
                        showError('Error al obtener los datos para el PDF');
                    }
                })
                .catch(error => {
                    showError('Error al generar el PDF');
                    console.error('Error:', error);
                });
        }
        
        function createPDF(heroData) {
            let powersHtml = '';
            
            if (heroData.powers && Array.isArray(heroData.powers) && heroData.powers.length > 0) {
                heroData.powers.forEach(power => {
                    powersHtml += `<li>${power.power_name}</li>`;
                });
            } else {
                powersHtml = '<li>No se encontraron poderes registrados</li>';
            }
            
            const pdfContent = `
                <div style="padding: 20px; font-family: Arial, sans-serif;">
                    <h1 style="text-align: center; color: #e74c3c;">${heroData.hero_name}</h1>
                    
                    <p style="text-align: center; font-size: 16px;">
                        ${heroData.full_name ? '(' + heroData.full_name + ')' : ''}
                    </p>
                    
                    <h2 style="color: #3498db; border-bottom: 2px solid #3498db; padding-bottom: 5px;">
                        Poderes y Habilidades
                    </h2>
                    
                    <ul style="font-size: 14px; line-height: 1.6;">
                        ${powersHtml}
                    </ul>
                    
                    <p style="text-align: center; margin-top: 30px; font-size: 12px; color: #7f8c8d;">
                        Documento generado el ${new Date().toLocaleDateString()}
                    </p>
                </div>
            `;
            
            const element = document.createElement('div');
            element.innerHTML = pdfContent;
            
            const opt = {
                margin: [10, 10, 10, 10],
                filename: `${heroData.hero_name}_poderes.pdf`,
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };
            
            html2pdf().set(opt).from(element).save();
        }
        
        function showError(message) {
            errorMessage.textContent = message;
            errorMessage.style.display = 'block';
        }
    </script>
</body>
</html>