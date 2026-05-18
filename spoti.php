<?php
$tracks = [
    'Dance Tonight',
    'Moonlight Ride',
    'Easy Listen',
];

$trackIndex = isset($_POST['track']) ? (int) $_POST['track'] : null;
$action = $_POST['action'] ?? null;
$message = '';
$selectedTrack = null;

if ($trackIndex !== null && isset($tracks[$trackIndex])) {
    $selectedTrack = $tracks[$trackIndex];
    if ($action === 'play') {
        $message = "▶ Playing: $selectedTrack";
    } elseif ($action === 'pause') {
        $message = "⏸ Paused: $selectedTrack";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Spot i</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-slate-100 p-6">
    <div class="max-w-lg mx-auto bg-white rounded-3xl shadow-lg p-6">
        <h1 class="text-3xl font-bold text-slate-900 text-center mb-4">Simple Spot i</h1>
        <p class="text-sm text-slate-600 text-center mb-6">A smaller music demo with one basic play/pause form.</p>

        <form method="POST" class="space-y-4">
            <label class="block">
                <span class="text-sm font-semibold text-slate-700">Choose a track</span>
                <select name="track" class="mt-2 w-full rounded-xl border px-4 py-3 text-slate-900">
                    <?php foreach ($tracks as $index => $track): ?>
                        <option value="<?= $index ?>" <?= $trackIndex === $index ? 'selected' : '' ?>><?= htmlspecialchars($track) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>

            <div class="grid grid-cols-2 gap-3">
                <button type="submit" name="action" value="play" class="rounded-xl bg-slate-900 text-white py-3 font-semibold">Play</button>
                <button type="submit" name="action" value="pause" class="rounded-xl bg-slate-200 text-slate-900 py-3 font-semibold">Pause</button>
            </div>
        </form>

        <?php if ($message !== ''): ?>
            <div class="mt-6 rounded-2xl bg-slate-50 border border-slate-200 p-4 text-slate-800 font-semibold">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <div class="mt-6 text-center text-sm text-slate-500">
            <a href="minispotify.php" class="text-slate-900 underline">Back to Mini Spotify</a>
        </div>
    </div>
</body>

</html>