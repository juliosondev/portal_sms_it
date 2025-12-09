 <!-- /Main Wrapper -->
	
	<!-- jQuery -->
    <script src="assets/js/jquery-3.7.1.min.js"></script>
        
    <!-- Bootstrap Core JS -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
	
	<!-- Slimscroll JS -->
    <script src="assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>

    <!-- Swiper JS -->
	<script src="assets/plugins/swiper/swiper.min.js"></script>

    <!-- FancyBox JS -->
    <script src="assets/plugins/fancybox/jquery.fancybox.min.js"></script>

    <!-- Select JS -->
    <script src="assets/plugins/select2/js/select2.min.js"></script>

    <!-- Datetimepicker JS -->
	<script src="assets/js/moment.min.js"></script>
	<script src="assets/js/bootstrap-datetimepicker.min.js"></script>

	<!-- Custom JS -->
    <script src="assets/js/script.js"></script> 

    <!-- excel export script -->
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

    <script>
        document.getElementById('excelFile').addEventListener('change', function (e) {

            let file = e.target.files[0];
            if (!file) return;

            let reader = new FileReader();

            reader.onload = function (e) {
                let data = new Uint8Array(e.target.result);
                let workbook = XLSX.read(data, { type: 'array' });

                // Pega a primeira folha (sheet)
                let firstSheet = workbook.Sheets[workbook.SheetNames[0]];

                // Converte para JSON
                let json = XLSX.utils.sheet_to_json(firstSheet, { header: 1 });

                // Pega apenas as primeiras 10 linhas
                let preview = json.slice(0, 10);

                // Criar tabela
                let html = "<table class='table zebra-table'>";
                preview.forEach(row => {
                    html += "<tr>";
                    row.forEach(cell => {
                        html += `<td>${cell !== undefined ? cell : ''}</td>`;
                    });
                    html += "</tr>";
                });
                html += "</table>";

                document.getElementById('previewTable').innerHTML = html;
            };

            reader.readAsArrayBuffer(file);
        });
    </script>