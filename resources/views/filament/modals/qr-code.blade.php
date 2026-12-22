<div style="text-align:center;padding:20px;">
    <div style="background:white;display:inline-block;padding:20px;border-radius:12px;margin-bottom:16px;">
        {!! QrCode::size(250)->generate($table->qr_url) !!}
    </div>
    <div style="margin-bottom:8px;">
        <strong>Table {{ $table->table_number }}</strong>
        @if($table->name) — {{ $table->name }} @endif
    </div>
    <div style="font-size:12px;color:gray;margin-bottom:16px;word-break:break-all;">
        {{ $table->qr_url }}
    </div>
    <a href="{{ $table->qr_url }}" target="_blank"
       style="display:inline-block;padding:8px 20px;background:#FF6B00;color:white;border-radius:8px;text-decoration:none;font-weight:600;font-size:13px;">
        Open Link
    </a>
</div>
