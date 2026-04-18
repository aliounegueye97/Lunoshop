<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<style>body {
    font-family: Arial;
    margin: 0;
    background: linear-gradient(120deg, #1e1e1e, #3a3a3a);
    color: white;
}

header {
    display: flex;
    justify-content: space-between;
    padding: 15px;
    background: black;
}

button {
    padding: 8px 12px;
    margin: 5px;
    border: none;
    cursor: pointer;
    background: #ff4d4d;
    color: white;
    transition: 0.3s;
}

button:hover {
    transform: scale(1.1);
    background: #ff1a1a;
}

.products {
    display: flex;
    gap: 20px;
    padding: 20px;
    justify-content: center;
}

.product {
    background: white;
    color: black;
    padding: 15px;
    border-radius: 10px;
    width: 200px;
    text-align: center;
    animation: fadeIn 0.5s ease;
}

@keyframes fadeIn {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
}

.cart {
    padding: 20px;
}

.modal {
    display: none;
    position: fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background: rgba(0,0,0,0.7);
}

.modal-content {
    background: white;
    color: black;
    padding: 20px;
    margin: 100px auto;
    width: 300px;
    border-radius: 10px;
}

/* Styles pour les détails de paiement */
.payment-methods {
    margin-top: 1.5rem;
}

.payment-methods label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 500;
    color: #333;
}

.payment-select {
    width: 100%;
    padding: 0.8rem;
    margin-bottom: 1rem;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    font-size: 1rem;
    cursor: pointer;
}

.payment-details {
    margin: 1rem 0;
    padding: 1rem;
    background: #f9f9f9;
    border-radius: 10px;
    animation: fadeIn 0.3s ease;
}

.wave-info, .orange-info {
    text-align: center;
}

.wave-pay-btn {
    display: inline-block;
    background: linear-gradient(135deg, #00b4d8 0%, #0077b6 100%);
    color: white;
    padding: 12px 24px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: bold;
    margin: 15px 0;
    transition: transform 0.2s ease;
}

.wave-pay-btn:hover {
    transform: scale(1.05);
    box-shadow: 0 5px 15px rgba(0,180,216,0.3);
}

.wave-qr {
    margin: 15px 0;
}

.wave-qr img {
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.phone-input {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 1rem;
}

.send-wave-btn, .send-orange-btn {
    width: 100%;
    padding: 10px;
    background: #00b4d8;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s ease;
}

.send-orange-btn {
    background: #ff6600;
}

.send-wave-btn:hover, .send-orange-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 3px 10px rgba(0,0,0,0.2);
}

.small {
    font-size: 0.8rem;
    color: #666;
    margin-top: 5px;
}

.checkout-btn {
    width: 100%;
    padding: 1rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 1.1rem;
    cursor: pointer;
    transition: all 0.2s ease;
    margin-top: 1rem;
}

.checkout-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

/* ============================================ */
/* SECTION PAIEMENT & CONTACT - BAS DE PAGE */
/* ============================================ */

.bottom-section {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    padding: 4rem 2rem;
    margin-top: 3rem;
}

.container {
    max-width: 1400px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 3rem;
}

@media (max-width: 968px) {
    .container {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
}

/* Formulaire de paiement */
.payment-form-container,
.contact-form-container {
    background: white;
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}

.payment-form-container:hover,
.contact-form-container:hover {
    transform: translateY(-5px);
}

.payment-form-container h2,
.contact-form-container h2 {
    color: #667eea;
    margin-bottom: 0.5rem;
    font-size: 1.8rem;
}

.section-subtitle {
    color: #666;
    margin-bottom: 1.5rem;
    font-size: 0.95rem;
}

/* Styles des formulaires */
.payment-form,
.contact-form {
    margin-top: 1rem;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    margin-bottom: 1rem;
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group.full-width {
    grid-column: 1 / -1;
}

.form-group label {
    margin-bottom: 0.5rem;
    font-weight: 500;
    color: #333;
    font-size: 0.9rem;
}

.form-group input,
.form-group select,
.form-group textarea {
    padding: 0.8rem;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    font-size: 1rem;
    transition: all 0.3s ease;
    font-family: inherit;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.form-group textarea {
    resize: vertical;
    min-height: 100px;
}

/* Résumé du paiement */
.payment-summary {
    background: #f8f9fa;
    border-radius: 15px;
    padding: 1.5rem;
    margin: 1.5rem 0;
}

.payment-summary h3 {
    color: #333;
    margin-bottom: 1rem;
    font-size: 1.2rem;
}

.summary-details {
    display: flex;
    justify-content: space-between;
    padding: 0.5rem 0;
    color: #666;
}

.summary-details.total {
    border-top: 2px solid #e0e0e0;
    margin-top: 0.5rem;
    padding-top: 1rem;
    font-size: 1.2rem;
    font-weight: bold;
    color: #667eea;
}

/* Boutons de soumission */
.submit-payment-btn,
.submit-contact-btn {
    width: 100%;
    padding: 1rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 10px;
    font-size: 1.1rem;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s ease;
}

.submit-payment-btn:hover,
.submit-contact-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
}

.submit-payment-btn:active,
.submit-contact-btn:active {
    transform: translateY(0);
}

/* Informations de contact */
.contact-info {
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 2px solid #e0e0e0;
}

.contact-info h3 {
    color: #333;
    margin-bottom: 1rem;
    font-size: 1.2rem;
}

.info-items {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

@media (max-width: 768px) {
    .info-items {
        grid-template-columns: 1fr;
    }
}

.info-item {
    display: flex;
    gap: 1rem;
    align-items: flex-start;
    padding: 0.8rem;
    background: #f8f9fa;
    border-radius: 10px;
}

.info-icon {
    font-size: 1.5rem;
}

.info-item strong {
    display: block;
    color: #333;
    margin-bottom: 0.3rem;
}

.info-item p {
    color: #666;
    margin: 0;
    font-size: 0.85rem;
}

/* Footer */
.footer {
    background: #1a1a2e;
    color: white;
    padding: 3rem 2rem 1rem;
    margin-top: 0;
}

.footer-content {
    max-width: 1400px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 2rem;
    margin-bottom: 2rem;
}

.footer-section h3 {
    margin-bottom: 1rem;
    font-size: 1.2rem;
}

.footer-section p {
    color: #aaa;
    line-height: 1.6;
}

.footer-section ul {
    list-style: none;
    padding: 0;
}

.footer-section ul li {
    margin-bottom: 0.5rem;
}

.footer-section ul li a {
    color: #aaa;
    text-decoration: none;
    transition: color 0.3s ease;
}

.footer-section ul li a:hover {
    color: #667eea;
}

.social-links {
    display: flex;
    gap: 1rem;
    margin-top: 1rem;
    flex-wrap: wrap;
}

.social-link {
    color: #aaa;
    text-decoration: none;
    transition: color 0.3s ease;
}

.social-link:hover {
    color: #667eea;
}

.payment-icons {
    display: flex;
    flex-wrap: wrap;
    gap: 0.8rem;
    margin: 1rem 0;
}

.payment-icons span {
    background: rgba(255,255,255,0.1);
    padding: 0.3rem 0.8rem;
    border-radius: 20px;
    font-size: 0.85rem;
}

.secure {
    color: #4caf50;
    font-size: 0.85rem;
}

.footer-bottom {
    text-align: center;
    padding-top: 2rem;
    border-top: 1px solid rgba(255,255,255,0.1);
    color: #aaa;
    font-size: 0.85rem;
}</style>

   
        
        <!-- Formulaire de Contact -->
        <div class="contact-form-container">
            <h2>📞 Contactez-nous</h2>
            <p class="section-subtitle">Une question ? Un problème ? Écrivez-nous !</p>
            
            <form id="contact-form" onsubmit="event.preventDefault(); sendContact();">
                <div class="form-row">
                    <div class="form-group">
                        <label for="contact-name">👤 Nom complet</label>
                        <input type="text" id="contact-name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="contact-email">📧 Email</label>
                        <input type="email" id="contact-email" name="email"  required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="contact-phone">📱 Téléphone</label>
                        <input type="tel" id="contact-phone" name="phone" >
                    </div>
                    
                    <div class="form-group">
                        <label for="contact-subject">📝 Sujet</label>
                        <select id="contact-subject" name="subject" required>
                            <option value="">Sélectionnez un sujet</option>
                            <option value="order">Question sur une commande</option>
                            <option value="product">Information produit</option>
                            <option value="payment">Problème de paiement</option>
                            <option value="delivery">Livraison</option>
                            <option value="return">Retour / Échange</option>
                            <option value="other">Autre</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group full-width">
                        <label for="contact-message">💬 Message</label>
                        <textarea id="contact-message" name="message" rows="5" placeholder="Votre message..." required></textarea>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group full-width">
                        <label>
                            <input type="checkbox" name="newsletter" value="1">
                            Je souhaite recevoir la newsletter et les offres exclusives
                        </label>
                    </div>
                </div>
                
                <button type="submit" class="submit-contact-btn">
                    ✉️ Envoyer le message
                </button>
            </form>
            
            <div class="contact-info">
                <h3>Ou contactez-nous directement</h3>
                <div class="info-items">
                    <div class="info-item">
                        <span class="info-icon">📍</span>
                        <div>
                            <strong>Adresse</strong>
                            <p>Sor diagne, Saint-Louis, Sénégal</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <span class="info-icon">📞</span>
                        <div>
                            <strong>Téléphone</strong>
                            <p>+221 781837310</p>
                            <p>+221 707873297 (WhatsApp)</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <span class="info-icon">✉️</span>
                        <div>
                            <strong>Email</strong>
                            <p>aliounegueye892@gmail.com</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <span class="info-icon">⏰</span>
                        <div>
                            <strong>Horaires</strong>
                            <p>Lundi - Vendredi: 9h - 19h</p>
                            <p>Samedi: 10h - 17h</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h3>👗 LUNOSHOP</h3>
                <p>Votre boutique en ligne de mode premium. Qualité et style au meilleur prix.</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 LUNOSHOP - Tous droits réservés</p>
        </div>
    </div>
</footer>



</body>
</html>