
import ExcelJS from 'exceljs';

document.addEventListener('DOMContentLoaded', () => {
    const exportButton = document.getElementById('exportExcelBtn');

    if (!exportButton) return;

    exportButton.addEventListener('click', async () => {
        const originalText = exportButton.textContent;

        try {
            exportButton.disabled = true;
            exportButton.textContent = 'Sedang membuat Excel...';

            // Ambil filter dari formulir
            const form = exportButton.closest('form');
            const formData = new FormData(form);
            const params = new URLSearchParams();

            for (const [key, value] of formData.entries()) {
                if (value) {
                    params.append(key, value);
                }
            }

            // Ambil data reservasi dari Laravel
            const url = new URL(
                exportButton.dataset.url,
                window.location.origin
            );

            url.search = params.toString();

            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                },
            });

            if (!response.ok) {
                throw new Error('Gagal mengambil data reservasi.');
            }

            const result = await response.json();

            // Buat workbook Excel
            const workbook = new ExcelJS.Workbook();
            const worksheet = workbook.addWorksheet('Data Reservasi');

            worksheet.columns = [
                { header: 'Kode Booking', key: 'booking_code', width: 22 },
                { header: 'Nama Tamu', key: 'guest_name', width: 25 },
                { header: 'Email Tamu', key: 'guest_email', width: 30 },
                { header: 'Tipe Kamar', key: 'room_type', width: 20 },
                { header: 'No. Kamar', key: 'room_number', width: 15 },
                { header: 'Check-In', key: 'check_in', width: 18 },
                { header: 'Check-Out', key: 'check_out', width: 18 },
                { header: 'Malam', key: 'total_nights', width: 12 },
                { header: 'Total Harga (Rp)', key: 'total_price', width: 22 },
                { header: 'Status', key: 'status', width: 18 },
            ];

            // Masukkan data reservasi
            worksheet.addRows(result.bookings);

            // Format judul kolom
            const headerRow = worksheet.getRow(1);
            headerRow.font = {
                bold: true,
                color: { argb: 'FFFFFFFF' },
            };
            headerRow.fill = {
                type: 'pattern',
                pattern: 'solid',
                fgColor: { argb: 'FF047857' },
            };
            headerRow.alignment = {
                vertical: 'middle',
                horizontal: 'center',
            };

            // Format kolom harga
            worksheet.getColumn('total_price').numFmt = '#,##0';

            // Aktifkan filter dan bekukan baris judul
            worksheet.autoFilter = {
                from: 'A1',
                to: 'J1',
            };
            worksheet.views = [
                { state: 'frozen', ySplit: 1 },
            ];

            // Buat dan unduh file .xlsx
            const buffer = await workbook.xlsx.writeBuffer();

            const blob = new Blob([buffer], {
                type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            });

            const downloadUrl = URL.createObjectURL(blob);
            const link = document.createElement('a');

            link.href = downloadUrl;
            link.download = result.filename;
            link.click();

            URL.revokeObjectURL(downloadUrl);

        } catch (error) {
            console.error('Excel export error:', error);
            alert('Gagal mengunduh Excel. Silakan coba kembali.');
        } finally {
            exportButton.disabled = false;
            exportButton.textContent = originalText;
        }
    });
});

