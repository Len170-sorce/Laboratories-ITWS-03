<?php
interface Playable
{
    public function play();
    public function pause();
}

abstract class Account
{
    protected $username, $plan;
    public function __construct($u, $p)
    {
        $this->username = $u;
        $this->plan = $p;
    }
    public function getUsername()
    {
        return $this->username;
    }
    public function getPlan()
    {
        return $this->plan;
    }
    abstract public function displayInfo();
    abstract public function showAds();
}

class Premium extends Account
{
    public function displayInfo()
    {
        return "Premium Account - User: {$this->username}, Plan: {$this->plan}, Ads: No";
    }
    public function showAds()
    {
        return false;
    }
}

class Free extends Account
{
    public function displayInfo()
    {
        return "Free Account - User: {$this->username}, Plan: {$this->plan}, Ads: Yes";
    }
    public function showAds()
    {
        return true;
    }
}

class Music implements Playable
{
    private $title, $filePath, $isPlaying = false;
    public function __construct($t, $f)
    {
        $this->title = $t;
        $this->filePath = $f;
    }
    public function play()
    {
        $this->isPlaying = true;
        return "▶ Now Playing: <strong>{$this->title}</strong>";
    }
    public function pause()
    {
        $this->isPlaying = false;
        return "⏸️ Paused: <strong>{$this->title}</strong>";
    }
    public function getTitle()
    {
        return $this->title;
    }
    public function isPlaying()
    {
        return $this->isPlaying;
    }
}

$accountType = $_POST['accountType'] ?? null;
$username    = isset($_POST['username']) ? trim($_POST['username']) : null;
$action      = $_POST['action'] ?? null;
$trackIndex  = isset($_POST['track']) ? (int)$_POST['track'] : null;

$selectedAccount = null;
if ($accountType === 'premium' && $username) $selectedAccount = new Premium($username, "Premium");
elseif ($accountType === 'free' && $username) $selectedAccount = new Free($username, "Free");

$songs    = [new Music("Young Black and Rich", "Bnr.mp3")];
$files    = ["Bnr.mp3"];
$statuses = [];

foreach ($songs as $i => $song) {
    if ($action === 'play'  && $trackIndex === $i) {
        $song->play();
        $statuses[$i] = 'playing';
    } elseif ($action === 'pause' && $trackIndex === $i) {
        $song->pause();
        $statuses[$i] = 'paused';
    } else $statuses[$i] = 'ready';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Spotify</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gradient-to-br from-[#1a3a52] via-[#2d5a7b] to-[#4a90e2] p-5 font-sans">
    <div class="max-w-xl mx-auto bg-white rounded-2xl p-8 shadow-2xl">

        <div class="text-center mb-6">
            <h1 class="text-4xl font-bold text-blue-600">🎵 Mini Spotify</h1>
            <p class="text-sm text-slate-500 mt-2">Want a simpler version? <a href="spoti.php" class="underline">Open spoti.php</a>.</p>
        </div>

        <?php if ($selectedAccount === null): ?>
            <div class="bg-gray-100 rounded-xl p-5 mb-6">
                <h2 class="text-lg font-bold text-gray-700 mb-4">Choose Your Account Type</h2>
                <form method="POST">
                    <input type="text" name="username" required placeholder="Enter your username"
                        class="w-full px-4 py-3 mb-4 border-2 border-blue-500 rounded-lg outline-none font-sans">
                    <div class="flex gap-4">
                        <button type="submit" name="accountType" value="premium"
                            class="flex-1 py-5 border-2 border-gray-300 rounded-xl font-bold text-blue-600 bg-white hover:bg-blue-50 hover:border-blue-500 transition cursor-pointer">
                            ✨ Premium<br><small class="font-normal">No Ads</small>
                        </button>
                        <button type="submit" name="accountType" value="free"
                            class="flex-1 py-5 border-2 border-gray-300 rounded-xl font-bold text-red-400 bg-white hover:bg-red-50 hover:border-red-400 transition cursor-pointer">
                            📱 Free<br><small class="font-normal">With Ads</small>
                        </button>
                    </div>
                </form>
            </div>

        <?php else: ?>
            <div class="bg-gray-100 rounded-xl p-5 mb-6">
                <h2 class="text-lg font-bold text-gray-700 mb-3">Your Account</h2>
                <div class="bg-white px-4 py-3 rounded-lg border-l-4 border-blue-500 mb-3">
                    <?= ($accountType === 'premium' ? '✨ ' : '📱 ') . $selectedAccount->displayInfo() ?>
                </div>
                <form method="POST">
                    <button type="submit" onclick="return confirm('Change account type?');"
                        class="w-full py-2 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 transition cursor-pointer">
                        🔄 Change Account
                    </button>
                </form>
            </div>

            <div class="bg-gray-100 rounded-xl p-5">
                <h3 class="text-base font-bold text-gray-700 mb-4">🎧 Now Playing</h3>
                <?php foreach ($songs as $i => $song): $n = $i + 1;
                    $state = $statuses[$i]; ?>
                    <div class="bg-white p-4 rounded-lg border-2 border-gray-200 mb-4">

                        <?php if ($selectedAccount->showAds()): ?>
                            <div class="bg-yellow-50 border-l-4 border-yellow-400 text-yellow-700 font-bold text-center px-3 py-2 rounded mb-3">
                                🎯 AD: Spotify Premium only $9.99/month - Enjoy ad-free listening!
                            </div>
                        <?php endif; ?>

                        <?php if ($state === 'playing'): ?>
                            <audio src="<?= $files[$i] ?>" autoplay controls class="w-full mb-3"></audio>
                        <?php endif; ?>

                        <h4 class="font-bold text-blue-600 mb-3">Track <?= $n ?>: 🎵 <?= htmlspecialchars($song->getTitle()) ?></h4>
                        <form method="POST" class="flex gap-2">
                            <input type="hidden" name="accountType" value="<?= htmlspecialchars($accountType) ?>">
                            <input type="hidden" name="username" value="<?= htmlspecialchars($username) ?>">
                            <input type="hidden" name="track" value="<?= $i ?>">
                            <button type="submit" name="action" value="play"
                                class="flex-1 py-2 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 transition cursor-pointer">▶ Play</button>
                            <button type="submit" name="action" value="pause"
                                class="flex-1 py-2 bg-red-400 text-white font-bold rounded-lg hover:bg-red-500 transition cursor-pointer">⏸ Pause</button>
                        </form>

                        <div class="mt-3 px-3 py-2 rounded-lg font-bold
                        <?= $state === 'playing' ? 'bg-green-100 text-green-800' : ($state === 'paused' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-900') ?>">
                            <?php
                            if ($state === 'playing')    echo '▶ Now Playing: <strong>' . htmlspecialchars($song->getTitle()) . '</strong>';
                            elseif ($state === 'paused') echo '⏸ Paused: <strong>'      . htmlspecialchars($song->getTitle()) . '</strong>';
                            else                         echo 'Ready to play';
                            ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    </div>
</body>

</html>