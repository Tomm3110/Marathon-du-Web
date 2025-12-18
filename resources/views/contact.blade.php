@extends("layout.app")

@section("contenu")
        <div class="contact-container">
            <section class="contact-section">
                <div class="section-header">
                    <span class="line"></span>
                    <h2>Nous contacter</h2>
                </div>

                <div class="contact-grid">
                    <div class="contact-form-card">
                        <form action="#" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="name">Nom complet</label>
                                <input type="text" name="name" id="name" placeholder="Votre nom..." required>
                            </div>

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" name="email" id="email" placeholder="votre@email.com..." required>
                            </div>

                            <div class="form-group">
                                <label for="subject">Sujet</label>
                                <select name="subject" id="subject">
                                    <option value="support">Support technique</option>
                                    <option value="feedback">Suggestion</option>
                                    <option value="partnership">Partenariat</option>
                                    <option value="other">Autre</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="message">Message</label>
                                <textarea name="message" id="message" rows="5" placeholder="Comment pouvons-nous vous aider ?" required></textarea>
                            </div>

                            <button type="submit" class="btn-filter" disabled>Envoyer le message</button>
                        </form>
                    </div>

                    <aside class="contact-info" >
                        <div class="section-header">
                            <span class="line"></span>
                            <h2>Informations</h2>
                        </div>
                        <div class="info-card">
                            <p><strong>Email :</strong> contact@discoveries.com</p>
                            <p><strong>Localisation :</strong> Paris, France</p>
                            <p><strong>Réponse sous :</strong> 24h à 48h</p>
                        </div>

                        <div class="social-links">
                            <p>Suivez-nous sur nos réseaux pour ne rien manquer de l'actualité.</p>
                        </div>
                    </aside>
                </div>
            </section>
        </div>
@endsection