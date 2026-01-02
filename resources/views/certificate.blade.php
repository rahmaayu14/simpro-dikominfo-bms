<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sertifikat - {{ $registration->user->name }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Times New Roman', Times, serif;
            background: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        
        .certificate {
            width: 297mm;
            height: 210mm;
            background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
            border: 3px solid #1a365d;
            position: relative;
            padding: 40px 60px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
        }
        
        .certificate::before {
            content: '';
            position: absolute;
            top: 10px;
            left: 10px;
            right: 10px;
            bottom: 10px;
            border: 2px solid #2c5282;
            pointer-events: none;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .logo-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            margin-bottom: 15px;
        }
        
        .logo {
            width: 80px;
            height: 80px;
            object-fit: contain;
        }
        
        .org-name {
            text-align: center;
        }
        
        .org-name h2 {
            font-size: 18px;
            color: #1a365d;
            font-weight: bold;
            letter-spacing: 1px;
        }
        
        .org-name p {
            font-size: 12px;
            color: #4a5568;
        }
        
        .title {
            text-align: center;
            margin: 30px 0;
        }
        
        .title h1 {
            font-size: 42px;
            color: #1a365d;
            font-weight: bold;
            letter-spacing: 3px;
            text-transform: uppercase;
        }
        
        .title .number {
            font-size: 14px;
            color: #718096;
            margin-top: 5px;
        }
        
        .body {
            text-align: center;
            margin: 30px 0;
        }
        
        .body .intro {
            font-size: 16px;
            color: #4a5568;
            margin-bottom: 15px;
        }
        
        .recipient-name {
            font-size: 32px;
            font-weight: bold;
            color: #1a365d;
            border-bottom: 2px solid #2c5282;
            display: inline-block;
            padding: 5px 30px;
            margin: 10px 0;
        }
        
        .description {
            font-size: 16px;
            color: #4a5568;
            line-height: 1.8;
            max-width: 700px;
            margin: 20px auto;
        }
        
        .project-name {
            font-weight: bold;
            color: #1a365d;
        }
        
        .period {
            font-size: 14px;
            color: #718096;
            margin-top: 10px;
        }
        
        .footer {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-top: 40px;
            padding: 0 60px;
        }
        
        .date-section {
            text-align: center;
        }
        
        .date-section p {
            font-size: 14px;
            color: #4a5568;
        }
        
        .signature-section {
            text-align: center;
        }
        
        .signature-section .name {
            font-size: 16px;
            font-weight: bold;
            color: #1a365d;
            border-top: 1px solid #1a365d;
            padding-top: 5px;
            margin-top: 60px;
        }
        
        .signature-section .title-position {
            font-size: 12px;
            color: #4a5568;
        }
        
        .signature-section .nip-box {
            margin-top: 70px;
            padding-top: 8px;
            border-top: 1px solid #718096;
            display: block;
            font-size: 14px;
            color: #4a5568;
            min-width: 150px;
            text-align: left;
        }
        
        .print-button {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #1a365d;
            color: white;
            border: none;
            padding: 15px 30px;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        
        .print-button:hover {
            background: #2c5282;
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .certificate {
                box-shadow: none;
                margin: 0;
            }
            
            .print-button {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="certificate">
        <div class="header">
            <div class="logo-container">
                <img src="{{ asset('icon.png') }}" alt="Logo" class="logo">
                <div class="org-name">
                    <h2>DINAS KOMUNIKASI DAN INFORMATIKA</h2>
                    <h2>KABUPATEN BANYUMAS</h2>
                    <p>Jl. Prof. Dr. Soeharso No.45, Purwokerto</p>
                </div>
            </div>
        </div>
        
        <div class="title">
            <h1>Sertifikat</h1>
            <p class="number">No: {{ $certificateNumber }}</p>
        </div>
        
        <div class="body">
            <p class="intro">Diberikan kepada:</p>
            <div class="recipient-name">{{ $registration->user->name }}</div>
            
            <p class="description">
                Atas partisipasi dan kontribusinya dalam program 
                <span class="project-name">"{{ $registration->project->title }}"</span>
                yang diselenggarakan oleh Dinas Komunikasi dan Informatika Kabupaten Banyumas.
            </p>
            
            <p class="period">
                Periode: 
                {{ $registration->accepted_at ? $registration->accepted_at->format('d F Y') : '-' }}
                s/d
                {{ $registration->completed_at ? $registration->completed_at->format('d F Y') : '-' }}
            </p>
        </div>
        
        <div class="footer">
            <div class="date-section">
                <p>Purwokerto, {{ $registration->completed_at ? $registration->completed_at->translatedFormat('d F Y') : now()->translatedFormat('d F Y') }}</p>
            </div>
            
            <div class="signature-section">
                <div class="name">Kepala Dinas Kominfo</div>
                <div class="title-position">Kabupaten Banyumas</div>
                <div class="nip-box">NIP.</div>
            </div>
        </div>
    </div>
    
    <button class="print-button" onclick="window.print()">
        🖨️ Cetak / Download PDF
    </button>
</body>
</html>