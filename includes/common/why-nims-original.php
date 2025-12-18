<style>
@media (min-width: 768px) {
    .overlap-card {
        position: absolute;
        top: 20px;
        left: 48%;
        transform: translateX(-10%);
        width: 58%;
        height: 82%;
        border: 2px solid #CF2027 !important;
        background-color: rgba(255, 246, 246, 0.9);
        display: flex;
        align-items: stretch;
        /* Required to allow inner content to match height */
    }

    .scrollable-right {
        height: 100%;
        overflow-y: auto;
        padding-right: 10px;
        scrollbar-width: none; /* Firefox */
    }

    .scrollable-right::-webkit-scrollbar {
        display: none; /* Chrome, Safari */
    }

    .col-md-6.h-100 {
        height: 100%;
    }
}

.custom-border {
    border-bottom: 3px solid #CF2027;
    border-right: 3px solid #CF2027;
    padding-right: 3%;
    padding-bottom: 3%;
}
</style>


<section class="py-5 position-relative">
    <div class="container position-relative">
        <div class="row g-4">

            <!-- Left Column -->
            <div class="col-md-6 position-relative rounded bg-white custom-border h-100">
                <h4 class="fw-semibold mb-3 w-75">
                    <?= $whyNims['title']; ?>
                </h4>
                <div class="position-relative">
                    <img src="<?= $whyNims['image']['src']; ?>" alt="<?= $whyNims['image']['alt']; ?>"
                         class="img-fluid rounded shadow-sm w-100">
                </div>
            </div>
        </div>

        <!-- Right Column Overlapping Card -->
        <div class="overlap-card border border-danger p-4 rounded-1 mt-4 mt-md-0 shadow-sm">
            <div class="row g-3 h-100 scrollable-right">
                <div class="col-md-6 d-flex justify-content-center flex-column">
                    <ul class="list-unstyled mb-0 d-flex flex-column gap-4">
                        <?php foreach ($whyNims['points_left'] as $point): ?>
                            <li>
                                <strong><?= $point['title']; ?></strong><br>
                                <?= $point['desc']; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="col-md-6">
                    <div class="scrollable-right">
                        <ul class="list-unstyled mb-0 d-flex flex-column gap-4">
                            <?php foreach ($whyNims['points_right'] as $point): ?>
                                <li>
                                    <strong><?= $point['title']; ?></strong><br>
                                    <?= $point['desc']; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
