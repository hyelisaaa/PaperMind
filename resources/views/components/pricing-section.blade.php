<style>
    .pricing-section {
        padding: 80px 20px;
        background: linear-gradient(90deg,
                #eef0fb,
                #e7f7f2);
    }

    .pricing-container {
        max-width: 1000px;
        margin: auto;
        text-align: center;
    }

    .pricing-container h2 {
        font-size: 48px;
        margin-bottom: 12px;
        color: #1f2937;
    }

    .pricing-container .subtitle {
        font-size: 25px;
        color: #6b7280;
        margin-bottom: 40px;
    }

    .pricing-cards {
        display: flex;
        gap: 18px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .plan-card {
        position: relative;
        background: white;
        border: 2px solid #d8e6e1;
        border-radius: 18px;
        padding: 22px;
        width: 280px;
        cursor: pointer;
        transition: .25s;
        display: flex;
        flex-direction: column;
    }

    .plan-card:hover {
        transform: translateY(-3px);
    }

    .plan-card.active {
        border: 3px solid #19b29b;
    }

    .plan-card input {
        position: absolute;
        left: 15px;
        top: 20px;
    }

    .badge {
        position: absolute;
        top: -12px;
        left: 16px;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
    }

    .green {
        background: #19b29b;
        color: white;
    }

    .yellow {
        background: #ffc928;
        color: #1f2937;
    }

    .plan-info {
        margin-top: 10px;
    }

    .plan-info h3 {
        font-size: 18px;
        margin-bottom: 6px;
    }

    .plan-info .tagline {
        font-size: 12.5px;
        color: #6b7280;
        margin-bottom: 15px;
    }

    .price {
        display: flex;
        flex-direction: column;
    }

    .old {
        text-decoration: line-through;
        color: #999;
        font-size: 13px;
    }

    .price strong {
        font-size: 34px;
        color: #2f62e8;
    }

    .price small {
        color: #6b7280;
    }

    .pricing-btn {
        display: inline-block;
        margin-top: 35px;
        border: none;
        padding: 15px 50px;
        border-radius: 999px;
        background: linear-gradient(90deg,
                #19b29b,
                #3d66f5);
        color: white;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
    }

    .plan-benefits {
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid #edf1ef;
        display: flex;
        flex-direction: column;
        gap: 10px;
        text-align: left;
    }

    .plan-benefits div {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        color: #4b5563;
    }

    .plan-benefits i {
        color: #19b29b;
        font-size: 16px;
    }

    .plan-benefits .limited i {
        color: #ffc928;
    }

    .select-plan {
        margin-top: auto;
        border: none;
        border-radius: 999px;
        padding: 12px;
        font-weight: 600;
        cursor: pointer;
        background: linear-gradient(90deg,
                #19b29b,
                #3d66f5);
        color: white;
    }

    @media(max-width:900px) {
        .features-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<section class="pricing-section">

    <div class="pricing-container">

        <h2><b>Choose your plan</b></h2>
        <p class="subtitle">Simple pricing, no hidden fees. Cancel anytime.</p>

        <div class="pricing-cards">

            <!-- Trial -->
            <label class="plan-card">

                <input type="radio" name="plan" value="trial" data-title="7-Day Trial" data-price="19999">

                <div class="plan-info">
                    <h3>7-Day Trial</h3>
                    <p class="tagline">Try everything before you commit</p>

                    <div class="price">
                        <strong>Rp.19.999</strong>
                        <small>one-time, 7 days access</small>
                    </div>
                </div>

                <div class="plan-benefits">
                    <div><i class="ti ti-check"></i> Plagiarism Checker</div>
                    <div><i class="ti ti-check"></i> AI Detector</div>
                    <div><i class="ti ti-check"></i> AI Humanizer</div>
                    <div><i class="ti ti-check"></i> Grammar Checker</div>
                    <div><i class="ti ti-check"></i> Paraphrasing Tool</div>
                    <div class="limited"><i class="ti ti-clock"></i> AI Chat (limited to 7 days)</div>
                </div>
            </label>

            <!-- Monthly -->
            <label class="plan-card active">
                <span class="badge green">Most Popular</span>

                <input type="radio" name="plan" value="monthly" data-title="Unlimited Monthly Plan" data-price="49999"
                    checked>

                <div class="plan-info">
                    <h3>Monthly Plan</h3>
                    <p class="tagline">Full access, billed every month</p>

                    <div class="price">
                        <span class="old">Rp.69.999</span>
                        <strong>Rp.49.999</strong>
                        <small>/month</small>
                    </div>
                </div>

                <div class="plan-benefits">
                    <div><i class="ti ti-check"></i> Unlimited Plagiarism Checker</div>
                    <div><i class="ti ti-check"></i> Unlimited AI Detector</div>
                    <div><i class="ti ti-check"></i> Unlimited AI Humanizer</div>
                    <div><i class="ti ti-check"></i> Unlimited Grammar Checker</div>
                    <div><i class="ti ti-check"></i> Unlimited AI Chat</div>
                    <div><i class="ti ti-check"></i> Unlimited Paraphrasing Tool</div>
                    <div><i class="ti ti-check"></i> Priority support</div>
                </div>
            </label>

            <!-- Annual -->
            <label class="plan-card">
                <span class="badge yellow">Best Value</span>

                <input type="radio" name="plan" value="annual" data-title="Unlimited Annual Plan" data-price="29999">

                <div class="plan-info">
                    <h3>Annual Plan</h3>
                    <p class="tagline">Save 40%, billed once a year</p>

                    <div class="price">
                        <span class="old">Rp.49.999</span>
                        <strong>Rp.29.999</strong>
                        <small>/month, billed Rp.359.988/year</small>
                    </div>
                </div>

                <div class="plan-benefits">
                    <div><i class="ti ti-check"></i> Unlimited Plagiarism Checker</div>
                    <div><i class="ti ti-check"></i> Unlimited AI Detector</div>
                    <div><i class="ti ti-check"></i> Unlimited AI Humanizer</div>
                    <div><i class="ti ti-check"></i> Unlimited Grammar Checker</div>
                    <div><i class="ti ti-check"></i> Unlimited AI Chat</div>
                    <div><i class="ti ti-check"></i> Unlimited Paraphrasing Tool</div>
                    <div><i class="ti ti-check"></i> Priority support</div>
                    <div><i class="ti ti-check"></i> Early access to new features</div>
                </div>
            </label>

        </div>

        <a href="#" id="getStartedBtn" class="pricing-btn">
            Get Started
        </a>

    </div>

</section>

<script>

    document
        .getElementById('getStartedBtn')
        .addEventListener('click', function (e) {

            e.preventDefault();

            const selectedPlan =
                document.querySelector(
                    'input[name="plan"]:checked'
                );

            if (!selectedPlan) {
                return;
            }

            const plan = selectedPlan.value;
            const title = selectedPlan.dataset.title;
            const price = selectedPlan.dataset.price;

            const params = new URLSearchParams({
                plan: plan,
                title: title,
                price: price
            });

            window.location.href = `/checkout?${params.toString()}`;

        });

    const cards =
        document.querySelectorAll('.plan-card');

    const radios =
        document.querySelectorAll('input[name="plan"]');

    radios.forEach(radio => {

        radio.addEventListener('change', () => {

            cards.forEach(card =>
                card.classList.remove('active')
            );

            radio.closest('.plan-card')
                .classList.add('active');

        });

    });

</script>