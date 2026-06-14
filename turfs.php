<?php
require_once 'includes/header.php';
require_once 'config/db_connect.php';

$result = $conn->query("SELECT * FROM turf ORDER BY turf_id ASC");

$sport_icons = [
    'Football' => '⚽', 'Cricket' => '🏏', 'Badminton' => '🏸',
    'Tennis' => '🎾', 'Multi-Sport' => '🏅', 'Volleyball' => '🏐'
];
$card_gradients = [
    'linear-gradient(135deg, #10b981, #059669)',
    'linear-gradient(135deg, #6366f1, #4f46e5)',
    'linear-gradient(135deg, #f59e0b, #d97706)',
    'linear-gradient(135deg, #ef4444, #dc2626)',
    'linear-gradient(135deg, #ec4899, #db2777)',
    'linear-gradient(135deg, #8b5cf6, #7c3aed)'
];
?>

<div class="page-container">
    <div class="section-header">
        <h2>🏟️ Available Turfs</h2>
        <a href="book.php" class="btn btn-primary btn-sm">📅 Book Now</a>
    </div>

    <div class="cards-grid">
        <?php if ($result->num_rows > 0): $i = 0; ?>
            <?php while ($turf = $result->fetch_assoc()): ?>
                <div class="turf-card">
                    <div class="turf-card-img" style="background:<?php echo $card_gradients[$i % count($card_gradients)]; ?>">
                        <?php echo $sport_icons[$turf['sport_type']] ?? '🏅'; ?>
                        <?php if ($turf['is_available']): ?>
                            <span class="badge">Available</span>
                        <?php endif; ?>
                    </div>
                    <div class="turf-card-body">
                        <h3><?php echo htmlspecialchars($turf['turf_name']); ?></h3>
                        <div class="location">📍 <?php echo htmlspecialchars($turf['location']); ?></div>
                        <div class="description"><?php echo htmlspecialchars($turf['description']); ?></div>
                        <span style="display:inline-block;padding:0.2rem 0.6rem;border-radius:12px;font-size:0.75rem;background:var(--accent-glow);color:var(--accent);font-weight:600;">
                            <?php echo htmlspecialchars($turf['sport_type']); ?>
                        </span>
                    </div>
                    <div class="turf-card-footer">
                        <div class="turf-price">₹<?php echo number_format($turf['price'], 0); ?> <span>/hr</span></div>
                        <a href="book.php?turf_id=<?php echo $turf['turf_id']; ?>" class="btn btn-primary btn-sm">Book →</a>
                    </div>
                </div>
            <?php $i++; endwhile; ?>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">🏟️</div>
                <h3>No turfs available</h3>
                <p>Check back later for new turfs!</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php $conn->close(); require_once 'includes/footer.php'; ?>
