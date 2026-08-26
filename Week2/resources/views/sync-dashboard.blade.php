<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Multi-Channel Sync Dashboard</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background: #f5f5f5;
            color: #222;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        h1 {
            margin-bottom: 10px;
        }

        .subtitle {
            color: #666;
            margin-bottom: 30px;
        }

        .status-card {
            background: white;
            padding: 20px;
            margin-bottom: 25px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .status-card h2 {
            margin-top: 0;
        }

        .status-summary {
            display: flex;
            gap: 20px;
            margin-bottom: 25px;
        }

        .summary-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #ddd;
            flex: 1;
        }

        .summary-box strong {
            display: block;
            font-size: 28px;
            margin-top: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }

        th,
        td {
            padding: 14px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #eee;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .success {
            color: green;
            font-weight: bold;
        }

        .failed {
            color: red;
            font-weight: bold;
        }

        .syncing {
            color: orange;
            font-weight: bold;
        }

        .unknown {
            color: gray;
        }

        .empty {
            background: white;
            padding: 30px;
            border-radius: 8px;
            text-align: center;
            color: #666;
        }

        .refresh-info {
            margin-top: 20px;
            color: #777;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Multi-Channel Catalog Sync</h1>

    <p class="subtitle">
        Monitor product synchronization status across Channel A and Channel B.
    </p>

    @php
        $successful = $syncStatuses->where('status', 'success')->count();
        $failed = $syncStatuses->where('status', 'failed')->count();
        $syncing = $syncStatuses->where('status', 'syncing')->count();
    @endphp

    <div class="status-summary">

        <div class="summary-box">
            Total Sync Records
            <strong>{{ $syncStatuses->count() }}</strong>
        </div>

        <div class="summary-box">
            Successful
            <strong class="success">{{ $successful }}</strong>
        </div>

        <div class="summary-box">
            Failed
            <strong class="failed">{{ $failed }}</strong>
        </div>

        <div class="summary-box">
            Syncing
            <strong class="syncing">{{ $syncing }}</strong>
        </div>

    </div>

    @if ($syncStatuses->isEmpty())

        <div class="empty">
            <h2>No synchronization records found.</h2>
            <p>Run a channel sync job to see the status here.</p>
        </div>

    @else

        <div class="status-card">

            <h2>Synchronization Status</h2>

            <table>

                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Channel</th>
                        <th>Status</th>
                        <th>Message</th>
                        <th>Last Synced</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($syncStatuses as $syncStatus)

                        <tr>

                            <td>
                                {{ $syncStatus->product->name ?? 'Unknown Product' }}
                            </td>

                            <td>
                                Channel {{ $syncStatus->channel }}
                            </td>

                            <td>

                                @if ($syncStatus->status === 'success')

                                    <span class="success">
                                        Success
                                    </span>

                                @elseif ($syncStatus->status === 'failed')

                                    <span class="failed">
                                        Failed
                                    </span>

                                @elseif ($syncStatus->status === 'syncing')

                                    <span class="syncing">
                                        Syncing
                                    </span>

                                @else

                                    <span class="unknown">
                                        {{ ucfirst($syncStatus->status) }}
                                    </span>

                                @endif

                            </td>

                            <td>
                                {{ $syncStatus->message ?? '-' }}
                            </td>

                            <td>
                                {{ $syncStatus->synced_at?->format('Y-m-d H:i:s') ?? '-' }}
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    @endif

    <p class="refresh-info">
        Dashboard refreshes automatically every 5 seconds.
    </p>

</div>

<script>
    setInterval(function () {
        window.location.reload();
    }, 5000);
</script>

</body>
</html>