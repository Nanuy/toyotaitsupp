<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Label Asset - {{ $asset->asset_code }}</title>
    <style>
        @media print {
            body { margin: 0; }
            .no-print { display: none; }
            .label-container { page-break-inside: avoid; }
        }
        
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
        }
        
        /* Default size - Small (8cm x 6cm) */
        .label-container {
            width: 8cm;
            height: 6cm;
            background: white;
            border: 2px solid #333;
            border-radius: 8px;
            padding: 8px;
            margin: 0 auto;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        /* Medium size (10cm x 7cm) */
        .label-container.medium {
            width: 10cm;
            height: 7cm;
            padding: 10px;
        }
        
        .label-container.medium .content {
            font-size: 11px;
        }
        
        .label-container.medium .asset-code {
            font-size: 16px;
        }
        
        .label-container.medium .company-name {
            font-size: 13px;
        }
        
        /* Large size (12cm x 8cm) */
        .label-container.large {
            width: 12cm;
            height: 8cm;
            padding: 12px;
        }
        
        .label-container.large .content {
            font-size: 12px;
        }
        
        .label-container.large .asset-code {
            font-size: 18px;
        }
        
        .label-container.large .company-name {
            font-size: 14px;
        }
        
        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 4px;
            margin-bottom: 6px;
        }
        
        .company-name {
            font-size: 11px;
            font-weight: bold;
            color: #333;
            margin: 0;
        }
        
        .asset-code {
            font-size: 14px;
            font-weight: bold;
            color: #000;
            margin: 2px 0;
            letter-spacing: 1px;
        }
        
        .content {
            font-size: 9px;
            line-height: 1.1;
        }
        
        .row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
        }
        
        .label {
            font-weight: bold;
            color: #555;
        }
        
        .value {
            color: #000;
            text-align: right;
            max-width: 60%;
            word-wrap: break-word;
        }
        
        .specs-section {
            margin-top: 4px;
            padding-top: 4px;
            border-top: 1px solid #ddd;
        }
        
        .specs-title {
            font-size: 8px;
            font-weight: bold;
            color: #333;
            margin-bottom: 2px;
        }
        
        .specs-content {
            font-size: 7px;
            color: #666;
            line-height: 1.2;
            max-height: 25px;
            overflow: hidden;
        }
        
        /* Medium size adjustments */
        .label-container.medium .specs-title {
            font-size: 10px;
        }
        
        .label-container.medium .specs-content {
            font-size: 9px;
            max-height: 35px;
        }
        
        /* Large size adjustments */
        .label-container.large .specs-title {
            font-size: 11px;
        }
        
        .label-container.large .specs-content {
            font-size: 10px;
            max-height: 45px;
        }
        
        .size-selector {
            text-align: center;
            margin: 20px 0;
            padding: 15px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .size-option {
            display: inline-block;
            margin: 0 10px;
            padding: 8px 15px;
            background: #f8f9fa;
            border: 2px solid #dee2e6;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .size-option:hover {
            background: #e9ecef;
            border-color: #007bff;
        }
        
        .size-option.active {
            background: #007bff;
            color: white;
            border-color: #007bff;
        }
        
        .print-button {
            margin: 20px auto;
            display: block;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }
        
        .print-button:hover {
            background: #0056b3;
        }
        
        .status-indicator {
            position: absolute;
            top: 4px;
            right: 4px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #28a745;
        }
        
        .status-indicator.rusak {
            background: #dc3545;
        }
        
        .status-indicator.maintenance {
            background: #ffc107;
        }
    </style>
</head>
<body>
    <div class="size-selector no-print">
        <h5>Pilih Ukuran Label:</h5>
        <div class="size-option active" onclick="changeSize('small')">
            <strong>Kecil</strong><br>
            <small>8cm x 6cm</small>
        </div>
        <div class="size-option" onclick="changeSize('medium')">
            <strong>Sedang</strong><br>
            <small>10cm x 7cm</small>
        </div>
        <div class="size-option" onclick="changeSize('large')">
            <strong>Besar</strong><br>
            <small>12cm x 8cm</small>
        </div>
    </div>
    
    <button class="print-button no-print" onclick="window.print()">
        <i class="fas fa-print"></i> Cetak Label
    </button>
    
    <div class="label-container" id="labelContainer">
        <div class="status-indicator {{ $asset->condition }}"></div>
        
        <div class="header">
            <p class="company-name">PT TOYOTA SETIA JAYA</p>
            <p class="asset-code">{{ $asset->asset_code }}</p>
        </div>
        
        <div class="content">
            <div class="row">
                <span class="label">Nama:</span>
                <span class="value">{{ Str::limit($asset->name, 22) }}</span>
            </div>
            
            <div class="row">
                <span class="label">Jenis:</span>
                <span class="value">{{ $asset->item ? Str::limit($asset->item->name, 18) : '-' }}</span>
            </div>
            
            <div class="row">
                <span class="label">Brand:</span>
                <span class="value">{{ Str::limit($asset->brand, 18) }}</span>
            </div>
            
            <div class="row">
                <span class="label">S/N:</span>
                <span class="value">{{ Str::limit($asset->serial_number, 18) }}</span>
            </div>
            
            <div class="row">
                <span class="label">Lokasi:</span>
                <span class="value">{{ $asset->location ? Str::limit($asset->location->name, 18) : '-' }}</span>
            </div>
            
            <div class="row">
                <span class="label">Kondisi:</span>
                <span class="value">{{ ucfirst($asset->condition) }}</span>
            </div>
            
            @if($asset->division)
            <div class="row">
                <span class="label">Divisi:</span>
                <span class="value">{{ Str::limit($asset->division, 18) }}</span>
            </div>
            @endif
            
            @if($asset->assigned_user)
            <div class="row">
                <span class="label">Assigned User:</span>
                <span class="value">{{ Str::limit($asset->assigned_user, 18) }}</span>
            </div>
            @endif
            
            <div class="row">
                <span class="label">Tgl:</span>
                <span class="value">{{ $asset->created_at->format('d/m/Y') }}</span>
            </div>
            
            @if($asset->specifications)
            <div class="specs-section">
                <div class="specs-title">Spesifikasi:</div>
                <div class="specs-content">
                    {{ Str::limit($asset->specifications, 120) }}
                </div>
            </div>
            @endif
        </div>
    </div>
    
    <div class="no-print" style="text-align: center; margin-top: 30px; color: #666;">
        <p><strong>Petunjuk Cetak:</strong></p>
        <p id="printInstructions">• Gunakan kertas sticker ukuran 8cm x 6cm</p>
        <p>• Set printer ke mode "Actual Size" atau "100%"</p>
        <p>• Pastikan margin printer minimal</p>
        <p>• Label sudah termasuk spesifikasi perangkat</p>
    </div>
    
    <script>
        function changeSize(size) {
            const container = document.getElementById('labelContainer');
            const options = document.querySelectorAll('.size-option');
            const instructions = document.getElementById('printInstructions');
            
            // Remove all size classes
            container.className = 'label-container';
            
            // Remove active class from all options
            options.forEach(option => option.classList.remove('active'));
            
            // Add new size class and activate option
            if (size === 'medium') {
                container.classList.add('medium');
                options[1].classList.add('active');
                instructions.textContent = '• Gunakan kertas sticker ukuran 10cm x 7cm';
            } else if (size === 'large') {
                container.classList.add('large');
                options[2].classList.add('active');
                instructions.textContent = '• Gunakan kertas sticker ukuran 12cm x 8cm';
            } else {
                options[0].classList.add('active');
                instructions.textContent = '• Gunakan kertas sticker ukuran 8cm x 6cm';
            }
        }
    </script>
</body>
</html>