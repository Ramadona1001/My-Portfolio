<form id="contactForm" class="contact-form glass-card" novalidate aria-label="Contact form">
    <div class="row g-3">
        <div class="col-md-6">
            <label for="contactName" class="form-label">{{ __('portfolio.contact.form.name') }}</label>
            <input type="text" class="form-control" id="contactName" name="name" required autocomplete="name" placeholder="{{ __('portfolio.contact.form.namePlaceholder') }}">
        </div>
        <div class="col-md-6">
            <label for="contactEmail" class="form-label">{{ __('portfolio.contact.form.email') }}</label>
            <input type="email" class="form-control" id="contactEmail" name="email" required autocomplete="email" placeholder="{{ __('portfolio.contact.form.emailPlaceholder') }}">
        </div>
        <div class="col-md-6">
            <label for="contactPhone" class="form-label">{{ __('portfolio.contact.form.phone') }}</label>
            <input type="tel" class="form-control" id="contactPhone" name="phone" autocomplete="tel" placeholder="{{ __('portfolio.contact.form.phonePlaceholder') }}">
        </div>
        <div class="col-md-6">
            <label for="contactSubject" class="form-label">{{ __('portfolio.contact.form.subject') }}</label>
            <select class="form-select" id="contactSubject" name="subject" required>
                <option value="">{{ __('portfolio.contact.form.subjectDefault') }}</option>
                <option value="web">{{ __('portfolio.contact.form.subjectWeb') }}</option>
                <option value="design">{{ __('portfolio.contact.form.subjectDesign') }}</option>
                <option value="seo">{{ __('portfolio.contact.form.subjectSeo') }}</option>
                <option value="consulting">{{ __('portfolio.contact.form.subjectConsulting') }}</option>
                <option value="other">{{ __('portfolio.contact.form.subjectOther') }}</option>
            </select>
        </div>
        <div class="col-12">
            <label for="contactMessage" class="form-label">{{ __('portfolio.contact.form.message') }}</label>
            <textarea class="form-control" id="contactMessage" name="message" rows="5" required placeholder="{{ __('portfolio.contact.form.messagePlaceholder') }}"></textarea>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-primary btn-lg btn-glow w-100">
                {{ __('portfolio.contact.form.submit') }}
                <i class="fas fa-paper-plane ms-2" aria-hidden="true"></i>
            </button>
        </div>
    </div>
    <div id="formFeedback" class="form-feedback" role="alert" aria-live="polite"></div>
</form>
