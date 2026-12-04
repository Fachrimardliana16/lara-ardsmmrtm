            <section data-panel="settings" hidden>
                <header class="admin-topbar">
                    <div>
                        <h1>Site settings</h1>
                        <p>Brand, contact details, page copy, repeated content, and the home hero. Changes apply to the public site.</p>
                    </div>
                    <div class="admin-topbar__actions">
                        <button type="button" class="btn btn--ghost btn--sm" data-settings-reset="site">Reset site</button>
                        <button type="button" class="btn btn--ghost btn--sm" data-settings-reset="hero">Reset playback</button>
                    </div>
                </header>

                <div class="settings-tabs" role="tablist" aria-label="Settings sections">
                    <button type="button" class="settings-tab is-active" data-settings-tab="site" role="tab" aria-selected="true">Website</button>
                    <button type="button" class="settings-tab" data-settings-tab="hero" role="tab" aria-selected="false">Hero</button>
                    <button type="button" class="settings-tab" data-settings-tab="pages" role="tab" aria-selected="false">Pages</button>
                    <button type="button" class="settings-tab" data-settings-tab="blocks" role="tab" aria-selected="false">Content</button>
                </div>

                <form id="settings-site-form" class="panel" data-settings-form="site">
                    <div class="panel__head">
                        <div>
                            <h2>Identity &amp; contact</h2>
                            <p>Used in the header, footer, contact page, and structured data.</p>
                        </div>
                    </div>
                    <div class="panel__body">
                        <div class="form-grid form-grid--2">
                            <div class="field">
                                <label for="set-name">Site name</label>
                                <input id="set-name" name="name" placeholder="Ardson Maritime">
                            </div>
                            <div class="field">
                                <label for="set-tagline">Tagline</label>
                                <input id="set-tagline" name="tagline" placeholder="Career Center">
                            </div>
                        </div>
                        <div class="field">
                            <label for="set-description">Site description <span class="req">*</span></label>
                            <textarea id="set-description" name="description" rows="3" placeholder="Meta description used by search engines"></textarea>
                            <span class="field__hint">150–160 characters reads best in search results.</span>
                        </div>
                        <div class="form-grid form-grid--2">
                            <div class="field">
                                <label for="set-favicon">Favicon path or URL</label>
                                <input id="set-favicon" name="favicon" placeholder="assets/favicon.svg">
                            </div>
                            <div class="field">
                                <label for="set-logo">Logo URL</label>
                                <input id="set-logo" name="logo" placeholder="Leave blank to use the lettered mark">
                            </div>
                        </div>
                        <div class="form-grid form-grid--2">
                            <div class="field">
                                <label for="set-email">Email</label>
                                <input id="set-email" name="email" type="email" placeholder="ardsonmaritime@outlook.com">
                            </div>
                            <div class="field">
                                <label for="set-phone">Phone (display)</label>
                                <input id="set-phone" name="phone" placeholder="(+62) 852-1125-4485">
                            </div>
                        </div>
                        <div class="form-grid form-grid--2">
                            <div class="field">
                                <label for="set-phone-link">Phone (dialable)</label>
                                <input id="set-phone-link" name="phone_link" placeholder="+6285211254485">
                            </div>
                            <div class="field">
                                <label for="set-site-url">Canonical site URL</label>
                                <input id="set-site-url" name="site_url" placeholder="https://www.ardsonmaritime.com">
                            </div>
                        </div>
                        <div class="field">
                            <label for="set-address">Address</label>
                            <input id="set-address" name="address" placeholder="Purbalingga, Central Java, Indonesia">
                        </div>
                        <div class="form-grid form-grid--3">
                            <div class="field">
                                <label for="set-city">City</label>
                                <input id="set-city" name="city" placeholder="Purbalingga">
                            </div>
                            <div class="field">
                                <label for="set-region">Region</label>
                                <input id="set-region" name="region" placeholder="Central Java">
                            </div>
                            <div class="field">
                                <label for="set-country">Country</label>
                                <input id="set-country" name="country" placeholder="Indonesia">
                            </div>
                        </div>
                        <div class="form-grid form-grid--2">
                            <div class="field">
                                <label for="set-lat">Latitude</label>
                                <input id="set-lat" name="latitude" type="number" step="0.0001" placeholder="-7.3058">
                            </div>
                            <div class="field">
                                <label for="set-lng">Longitude</label>
                                <input id="set-lng" name="longitude" type="number" step="0.0001" placeholder="109.3654">
                            </div>
                        </div>
                        <div class="field">
                            <label for="set-hours">Working hours</label>
                            <input id="set-hours" name="hours" placeholder="Mon–Fri, 08:00–17:00 WIB · Duty desk 24/7">
                            <span class="field__hint">Shown on the contact page and in the home About section.</span>
                        </div>
                        <div class="form-grid form-grid--3">
                            <div class="field">
                                <label for="set-facebook">Facebook URL</label>
                                <input id="set-facebook" name="social.facebook" placeholder="https://facebook.com/…">
                            </div>
                            <div class="field">
                                <label for="set-instagram">Instagram URL</label>
                                <input id="set-instagram" name="social.instagram" placeholder="https://instagram.com/…">
                            </div>
                            <div class="field">
                                <label for="set-linkedin">LinkedIn URL</label>
                                <input id="set-linkedin" name="social.linkedin" placeholder="https://linkedin.com/company/…">
                            </div>
                        </div>
                        <button type="submit" class="btn btn--primary">Save website settings</button>
                    </div>
                </form>

                <form id="settings-hero-form" class="panel" data-settings-form="hero" hidden>
                    <div class="panel__head">
                        <div>
                            <h2>Hero slideshow</h2>
                            <p>Up to five image, video, or text slides. Videos are compressed to WebM + MP4 with a WebP poster. Fallback copy is used if no slides exist.</p>
                        </div>
                        <div class="admin-topbar__actions">
                            <button type="button" class="btn btn--primary btn--sm" data-admin-new-slide>New slide</button>
                            <button type="submit" class="btn btn--ghost btn--sm">Save playback</button>
                        </div>
                    </div>

                    <div class="panel__body">
                        <div class="form-grid form-grid--3">
                            <div class="field">
                                <label for="set-hero-transition">Transition</label>
                                <select id="set-hero-transition" name="transition">
                                    <option value="fade">Fade</option>
                                    <option value="slide">Slide</option>
                                    <option value="zoom">Slow zoom</option>
                                </select>
                            </div>
                            <div class="field">
                                <label for="set-hero-autoplay">Autoplay</label>
                                <select id="set-hero-autoplay" name="autoplay">
                                    <option value="1">On</option>
                                    <option value="0">Off</option>
                                </select>
                            </div>
                            <div class="field">
                                <label for="set-hero-pause">Pause on hover</label>
                                <select id="set-hero-pause" name="pause_on_hover">
                                    <option value="1">Yes</option>
                                    <option value="0">No</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-grid form-grid--2">
                            <div class="field">
                                <label for="set-hero-show-dots">Show slide dots</label>
                                <select id="set-hero-show-dots" name="show_dots">
                                    <option value="1">Yes</option>
                                    <option value="0">No</option>
                                </select>
                            </div>
                            <div class="field">
                                <label for="set-hero-show-arrows">Show arrows</label>
                                <select id="set-hero-show-arrows" name="show_arrows">
                                    <option value="1">Yes</option>
                                    <option value="0">No</option>
                                </select>
                            </div>
                        </div>

                        <div id="slide-list" class="slide-list" data-slide-list></div>
                        <div class="table-empty" data-slide-empty hidden>No slides yet. The hero uses the fallback copy below.</div>

                        <h3 style="margin-top:2rem">Fallback copy</h3>
                        <p class="field__hint">Used when there are no slides, or while the API is loading.</p>
                        <div class="field">
                            <label for="set-hero-image">Background image URL</label>
                            <input id="set-hero-image" name="image" placeholder="https://images.unsplash.com/…">
                        </div>
                        <div class="field">
                            <label for="set-hero-eyebrow">Eyebrow</label>
                            <input id="set-hero-eyebrow" name="eyebrow" placeholder="Indonesian Maritime Manning Agency">
                        </div>
                        <div class="form-grid form-grid--2">
                            <div class="field">
                                <label for="set-hero-title">Headline (first part)</label>
                                <input id="set-hero-title" name="title" placeholder="Verified seafarers,">
                            </div>
                            <div class="field">
                                <label for="set-hero-accent">Headline (accent part)</label>
                                <input id="set-hero-accent" name="title_accent" placeholder="ready for the world's fleets">
                            </div>
                        </div>
                        <div class="field">
                            <label for="set-hero-lede">Intro paragraph</label>
                            <textarea id="set-hero-lede" name="lede" rows="4"></textarea>
                        </div>
                        <div class="form-grid form-grid--2">
                            <div class="field">
                                <label for="set-hero-badge-title">Badge title</label>
                                <input id="set-hero-badge-title" name="badge_title" placeholder="MLC 2006 compliant">
                            </div>
                            <div class="field">
                                <label for="set-hero-badge-text">Badge text</label>
                                <input id="set-hero-badge-text" name="badge_text" placeholder="Zero recruitment fees for seafarers">
                            </div>
                        </div>
                    </div>
                </form>

                <form id="settings-pages-form" class="panel" data-settings-form="pages" hidden>
                    <div class="panel__head">
                        <div>
                            <h2>Page content</h2>
                            <p>Override the hero copy, meta title, and meta description of any page. Legal pages can replace their full body.</p>
                        </div>
                        <div class="admin-topbar__actions">
                            <button type="button" class="btn btn--ghost btn--sm" data-page-load>Load current page</button>
                        </div>
                    </div>
                    <div class="panel__body">
                        <div class="form-grid form-grid--2">
                            <div class="field">
                                <label for="page-slug">Page</label>
                                <select id="page-slug" data-page-select></select>
                            </div>
                            <div class="field">
                                <label>Status</label>
                                <p class="field__hint" data-page-status>No override saved. Fields show the live page copy.</p>
                            </div>
                        </div>
                        <div class="field">
                            <label for="page-title">Meta title</label>
                            <input id="page-title" data-page-field="title" placeholder="Page title shown in the browser tab and search results">
                        </div>
                        <div class="field">
                            <label for="page-description">Meta description</label>
                            <textarea id="page-description" data-page-field="description" rows="3" placeholder="150–160 characters reads best"></textarea>
                        </div>
                        <div class="form-grid form-grid--2">
                            <div class="field">
                                <label for="page-eyebrow">Hero eyebrow</label>
                                <input id="page-eyebrow" data-page-field="eyebrow" placeholder="For seafarers">
                            </div>
                            <div class="field">
                                <label for="page-heading">Hero heading</label>
                                <input id="page-heading" data-page-field="heading" placeholder="Page headline">
                            </div>
                        </div>
                        <div class="field">
                            <label for="page-lede">Hero intro</label>
                            <textarea id="page-lede" data-page-field="lede" rows="3"></textarea>
                        </div>
                        <div class="field">
                            <label for="page-body">Legal body (HTML)</label>
                            <textarea id="page-body" data-page-field="body" rows="14" placeholder="&lt;h2&gt;…&lt;/h2&gt;&lt;p&gt;…&lt;/p&gt;"></textarea>
                            <span class="field__hint">Used on Privacy, Terms, and MLC Compliance only. Leave blank to keep the built-in body.</span>
                        </div>
                        <div class="admin-topbar__actions">
                            <button type="submit" class="btn btn--primary">Save page content</button>
                            <button type="button" class="btn btn--ghost" data-page-clear>Clear override</button>
                        </div>
                    </div>
                </form>

                <form id="settings-blocks-form" class="panel" data-settings-form="blocks" hidden>
                    <div class="panel__head">
                        <div>
                            <h2>Repeated content</h2>
                            <p>Audience cards, trust points, training programmes, FAQs, and process steps used across the site.</p>
                        </div>
                    </div>
                    <div class="panel__body">
                        <div class="field">
                            <label for="block-key">Section</label>
                            <select id="block-key" data-block-select>
                                <option value="audience">Home — audience cards</option>
                                <option value="trust">Home — trust strip</option>
                                <option value="training">Home — training programmes</option>
                                <option value="about">Home — about section</option>
                                <option value="jobs">Home — vacancies heading</option>
                                <option value="insights">Home — insight heading</option>
                                <option value="faq">Contact — FAQ</option>
                                <option value="stepsSeafarers">Seafarers — process steps</option>
                                <option value="stepsPrincipals">Principals — engagement steps</option>
                                <option value="stepsEmergency">Emergency — how it works</option>
                            </select>
                        </div>
                        <div data-block-editor></div>
                        <div class="admin-topbar__actions" style="margin-top:1.5rem">
                            <button type="submit" class="btn btn--primary">Save section</button>
                            <button type="button" class="btn btn--ghost" data-block-reset>Reset section</button>
                        </div>
                    </div>
                </form>

            </section>
