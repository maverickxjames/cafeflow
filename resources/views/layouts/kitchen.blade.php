<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Kitchen Display' }} — {{ \App\Models\Setting::get('app_name', 'Restogic') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg-base: #09090B;
            --bg-card: #18181B;
            --bg-card-hover: #27272A;
            --border: #27272A;
            --text-main: #FAFAFA;
            --text-muted: #A1A1AA;
            
            --col-new: #F59E0B;
            --col-accepted: #3B82F6;
            --col-preparing: #8B5CF6;
            --col-ready: #10B981;
        }

        body { 
            font-family: 'Outfit', sans-serif; 
            background: var(--bg-base); 
            color: var(--text-main); 
            height: 100vh; 
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        /* Scrollbars */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 4px; }

        .kds-header { 
            background: var(--bg-card); 
            border-bottom: 1px solid var(--border); 
            padding: 16px 24px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.5);
            z-index: 10;
        }
        .kds-title { 
            font-size: 22px; 
            font-weight: 800; 
            letter-spacing: -0.5px;
            color: var(--text-main);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .kds-view-toggle {
            background: rgba(139, 92, 246, 0.1);
            border: 1px solid rgba(139, 92, 246, 0.3);
            color: #C084FC;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
            font-family: 'Outfit', sans-serif;
        }
        .kds-view-toggle:hover { background: rgba(139, 92, 246, 0.2); }

        .kds-grid { 
            display: grid; 
            grid-template-columns: repeat(4, 1fr); 
            gap: 20px; 
            padding: 20px; 
            flex: 1;
            overflow: hidden; 
        }

        .kds-column { 
            background: rgba(24, 24, 27, 0.4);
            border: 1px solid var(--border); 
            border-radius: 16px; 
            display: flex; 
            flex-direction: column; 
            overflow: hidden; 
            backdrop-filter: blur(10px);
        }

        .kds-col-header { 
            padding: 16px; 
            border-bottom: 1px solid var(--border); 
            font-weight: 700; 
            font-size: 15px; 
            display: flex; 
            align-items: center; 
            justify-content: space-between; 
            background: rgba(24, 24, 27, 0.8);
        }
        
        .kds-col-pending { border-top: 4px solid var(--col-new); }
        .kds-col-pending .kds-count { background: var(--col-new); color: #000; }
        .kds-col-accepted { border-top: 4px solid var(--col-accepted); }
        .kds-col-accepted .kds-count { background: var(--col-accepted); color: #FFF; }
        .kds-col-preparing { border-top: 4px solid var(--col-preparing); }
        .kds-col-preparing .kds-count { background: var(--col-preparing); color: #FFF; }
        .kds-col-ready { border-top: 4px solid var(--col-ready); }
        .kds-col-ready .kds-count { background: var(--col-ready); color: #FFF; }

        .kds-count { padding: 2px 10px; border-radius: 20px; font-size: 13px; font-weight: 800; }

        .kds-col-body { flex: 1; overflow-y: auto; padding: 12px; display: flex; flex-direction: column; gap: 12px; }

        .kds-order { 
            background: var(--bg-card); 
            border: 1px solid var(--border); 
            border-radius: 12px; 
            padding: 16px; 
            transition: all 0.2s ease; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.3);
            display: flex;
            flex-direction: column;
            animation: slideIn 0.3s ease-out;
        }
        .kds-order:hover { transform: translateY(-2px); border-color: #3F3F46; }
        .kds-order.priority { border-color: #EF4444; background: rgba(239, 68, 68, 0.08); box-shadow: 0 0 15px rgba(239, 68, 68, 0.2); }

        .kds-order-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px; }
        .kds-order-number { font-size: 18px; font-weight: 800; color: var(--text-main); }
        .kds-table-badge { background: #27272A; color: var(--text-main); padding: 4px 10px; border-radius: 8px; font-size: 13px; font-weight: 700; border: 1px solid #3F3F46; }

        /* KOT Badge */
        .kds-kot-badge {
            display: inline-block;
            background: rgba(245, 158, 11, 0.15);
            color: #FBBF24;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 800;
            border: 1px solid rgba(245, 158, 11, 0.3);
            margin-left: 8px;
            letter-spacing: 0.5px;
        }

        /* Station Tag */
        .kds-station-tag {
            font-size: 10px;
            font-weight: 700;
            background: rgba(59, 130, 246, 0.1);
            color: #60A5FA;
            padding: 2px 6px;
            border-radius: 4px;
            border: 1px solid rgba(59, 130, 246, 0.2);
            white-space: nowrap;
        }

        .kds-timer { 
            display: inline-flex; align-items: center; gap: 6px;
            font-size: 12px; font-weight: 600; color: var(--text-muted); 
            background: #18181B; padding: 4px 10px; border-radius: 20px;
            border: 1px solid var(--border); margin-bottom: 16px;
        }
        .kds-timer.urgent { color: #F59E0B; border-color: rgba(245, 158, 11, 0.3); background: rgba(245, 158, 11, 0.1); }
        .kds-timer.warning { color: #F97316; border-color: rgba(249, 115, 22, 0.3); background: rgba(249, 115, 22, 0.1); }
        .kds-timer.critical { color: #EF4444; border-color: rgba(239, 68, 68, 0.3); background: rgba(239, 68, 68, 0.1); animation: pulse-urgent 2s infinite; }

        .kds-items { font-size: 14px; margin-bottom: 16px; flex: 1; }
        .kds-item-block { margin-bottom: 10px; border-bottom: 1px dashed var(--border); padding-bottom: 8px; }
        .kds-item-block:last-child { border-bottom: none; }
        .kds-item { padding: 4px 0; display: flex; gap: 10px; align-items: flex-start; }
        .kds-item-qty { color: var(--col-new); font-weight: 800; min-width: 24px; background: rgba(245, 158, 11, 0.1); padding: 2px 6px; border-radius: 6px; text-align: center; }
        .kds-item-name { font-weight: 500; color: var(--text-main); flex: 1; }
        .kds-item-name.done { text-decoration: line-through; opacity: 0.5; color: #10B981; }
        .kds-addon-tag { background: rgba(139, 92, 246, 0.15); color: #C084FC; font-size: 11px; padding: 2px 6px; border-radius: 4px; font-weight: 600; border: 1px solid rgba(139, 92, 246, 0.2); }
        .kds-instruction { font-size: 12px; color: #FBBF24; background: rgba(251, 191, 36, 0.1); padding: 6px 10px; border-radius: 6px; margin-top: 4px; border-left: 2px solid #FBBF24; font-weight: 500; }

        /* Item Check Button */
        .kds-item-check-btn {
            width: 24px; height: 24px; min-width: 24px;
            border-radius: 6px; border: 2px solid var(--border);
            background: transparent; cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            transition: all 0.2s; margin-top: 2px;
        }
        .kds-item-check-btn.pending { border-color: #F59E0B; color: #F59E0B; }
        .kds-item-check-btn.pending:hover { background: rgba(245, 158, 11, 0.15); }
        .kds-item-check-btn.preparing { border-color: #8B5CF6; color: #8B5CF6; animation: spin-slow 3s linear infinite; }
        .kds-item-check-btn.preparing:hover { background: rgba(139, 92, 246, 0.15); }
        .kds-item-check-btn.ready, .kds-item-check-btn.done { border-color: #10B981; color: #10B981; background: rgba(16, 185, 129, 0.1); cursor: default; }

        /* Progress Bar */
        .kds-progress-bar { height: 4px; background: #27272A; border-radius: 2px; margin-bottom: 8px; overflow: hidden; }
        .kds-progress-fill { height: 100%; background: linear-gradient(90deg, #8B5CF6, #10B981); border-radius: 2px; transition: width 0.5s ease; }

        .kds-actions { display: flex; gap: 8px; margin-top: auto; }
        .kds-btn { padding: 10px 16px; border: none; border-radius: 8px; font-size: 14px; font-weight: 700; cursor: pointer; transition: all 0.2s; flex: 1; text-transform: uppercase; letter-spacing: 0.5px; font-family: 'Outfit', sans-serif; }
        .kds-btn-accept { background: var(--col-accepted); color: white; }
        .kds-btn-prepare { background: var(--col-preparing); color: white; }
        .kds-btn-ready { background: var(--col-ready); color: white; }
        .kds-btn-priority { background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); color: #EF4444; flex: 0; padding: 10px 14px; }
        .kds-btn-print { background: rgba(255,255,255,0.05); border: 1px solid var(--border); color: var(--text-muted); flex: 0; padding: 10px 14px; }
        .kds-btn-print:hover { background: rgba(255,255,255,0.1); }
        .kds-btn:hover { filter: brightness(1.2); transform: translateY(-1px); }
        .kds-btn:active { transform: translateY(1px); }

        /* Aggregate View */
        .kds-aggregate-container { flex: 1; overflow-y: auto; padding: 20px; }
        .kds-aggregate-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .kds-aggregate-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 16px; }
        .kds-agg-card { background: var(--bg-card); border: 1px solid var(--border); border-radius: 12px; padding: 16px; transition: all 0.2s; }
        .kds-agg-card:hover { border-color: #3F3F46; transform: translateY(-2px); }
        .kds-agg-card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
        .kds-agg-qty { font-size: 24px; font-weight: 800; color: var(--col-preparing); margin-right: 8px; }
        .kds-agg-name { font-size: 16px; font-weight: 700; }
        .kds-agg-station { font-size: 11px; font-weight: 700; background: rgba(59, 130, 246, 0.1); color: #60A5FA; padding: 3px 8px; border-radius: 6px; border: 1px solid rgba(59, 130, 246, 0.2); }
        .kds-agg-tables { font-size: 12px; color: var(--text-muted); margin-bottom: 10px; display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
        .kds-agg-table-badge { background: #27272A; padding: 2px 6px; border-radius: 4px; font-weight: 600; font-size: 11px; }
        .kds-agg-status-bar { display: flex; gap: 16px; margin-bottom: 12px; padding: 8px 12px; background: rgba(0,0,0,0.2); border-radius: 8px; }
        .kds-agg-status-item { display: flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 600; }
        .kds-agg-dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; }
        .kds-agg-items-list { display: flex; flex-direction: column; gap: 6px; }
        .kds-agg-item-row { display: flex; align-items: center; gap: 10px; padding: 6px 8px; background: rgba(0,0,0,0.15); border-radius: 6px; }

        @keyframes pulse-urgent { 0%, 100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4); } 50% { box-shadow: 0 0 0 6px rgba(239, 68, 68, 0); } }
        @keyframes slideIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes spin-slow { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }

        /* Print Styles */
        @media print {
            body { background: #fff !important; color: #000 !important; }
            .kds-header, .kds-grid, .kds-aggregate-container, .kds-actions { display: none !important; }
            .kot-print-template { display: block !important; }
        }
    </style>
    @livewireStyles
</head>
<body>
    {{ $slot }}
    @livewireScripts
    <script>
        document.addEventListener('livewire:init', () => {
            Livewire.on('play-notification-sound', () => {
                try { new Audio('/sounds/notification.mp3').play(); } catch(e) {}
            });
            Livewire.on('play-ready-sound', () => {
                try { new Audio('/sounds/notification.mp3').play(); } catch(e) {}
            });
        });

        function printKot(orderId) {
            const el = document.getElementById('kot-print-' + orderId);
            if (!el) return;
            const win = window.open('', '_blank', 'width=320,height=600');
            win.document.write('<html><head><title>KOT Print</title><style>body{margin:0;padding:0;font-family:"Courier New",monospace;}</style></head><body>');
            win.document.write(el.innerHTML);
            win.document.write('</body></html>');
            win.document.close();
            win.focus();
            setTimeout(() => { win.print(); win.close(); }, 300);
        }
    </script>
</body>
</html>
