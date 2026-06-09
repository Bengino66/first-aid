<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emergency Info & First Aid</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

   <?php include 'header.php'; ?>

    <main class="container" id="main-content" tabindex="-1">
        <section class="results-section">
            <h2>Verified Emergency Contacts</h2>
            <div class="grid">
                <?php include 'fetch_contacts.php'; ?>
            </div>
        </section>

        <hr>

      <section class="first-aid-section">
    <h2>First Aid Guidance</h2>
    <div class="grid">
        
        <div class="card">
            <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=400" class="card-img" alt="Illustration of choking first aid procedure">
            <div class="card-content">
                <h3>Choking</h3>
                <p>Learn the 5-and-5 approach: 5 back blows and 5 abdominal thrusts.</p>
                <a href="choking.php" class="call-btn" style="background: #222;">Read Guide</a>
            </div>
        </div>

        <div class="card">
            <img src="https://images.unsplash.com/photo-1516549655169-df83a0774514?w=400" class="card-img" alt="Illustration of heavy bleeding first aid procedure">
            <div class="card-content">
                <h3>Heavy Bleeding</h3>
                <p>Apply firm, steady pressure to the wound using a clean cloth.</p>
                <a href="bleeding.php" class="call-btn" style="background: #222;">Read Guide</a>
            </div>
        </div>

        <div class="card">
    <img src="https://images.unsplash.com/photo-1584036561566-baf8f5f1b144?w=400" class="card-img" alt="Illustration of burns and scalds first aid procedure">
    <div class="card-content">
        <h3>Burns & Scalds</h3>
        <p>Cool the burn with running water for 20 minutes...</p>
        <a href="burns.php" class="call-btn" style="background: #222;">Read Guide</a>
    </div>
</div>

<div class="card">
    <img src="https://images.unsplash.com/photo-1530213786676-41ad9f7736f6?w=400" class="card-img" alt="Illustration of broken bones first aid procedure">
    <div class="card-content">
        <h3>Broken Bones</h3>
        <p>Immobilize the limb and apply ice to reduce swelling...</p>
        <a href="fractures.php" class="call-btn" style="background: #222;">Read Guide</a>
    </div>
</div>

    </div>
</section>


        <section class="training-section">
    <div class="container">
        <h2>Expert Training Resources</h2>
        <div class="card" style="background: #222; color: white; padding: 30px; text-align: center;">
            <p>Access our full library of verified medical manuals and training guides.</p>
            <a href="training.php" class="call-btn" style="background: #fff; color: #222; display: inline-block; width: auto; padding: 10px 30px;">Enter Training Library</a>
        </div>
    </div>
</section>

    </main>

    <?php include 'footer.php'; ?>

</body>
</html>