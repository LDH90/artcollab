<div x-data="badgeUpdater()" x-init="init()" class="hidden">
    <script>
        function badgeUpdater() {
            return {
                pollInterval: null,
                badges: {},

                async init() {
                    // Initial fetch
                    await this.fetchBadges();
                    
                    // Poll every 30 seconds (customizable - adjust interval as needed)
                    this.pollInterval = setInterval(() => this.fetchBadges(), 30000);
                },

                async fetchBadges() {
                    try {
                        const response = await fetch('/api/badges/unverified-counts');
                        
                        if (!response.ok) return;
                        
                        const data = await response.json();
                        
                        // Map resource keys to resource class names (used in URL paths)
                        const resourceMap = {
                            'artists': 'artists',
                            'partners': 'partners',
                            'serviceProviders': 'service-providers',
                            'eventOrganizers': 'event-organizers',
                            'brands': 'brands',
                            'culturalInstitutions': 'cultural-institutions',
                        };

                        // Update badges for each resource
                        Object.entries(resourceMap).forEach(([dataKey, urlPath]) => {
                            const count = data[dataKey];
                            const selector = `a[href*='/${urlPath}']`;
                            const navLink = document.querySelector(selector);
                            
                            if (!navLink) return;
                            
                            // Check if badge already exists
                            let badge = navLink.querySelector('[data-badge-count]');
                            
                            if (count > 0) {
                                if (!badge) {
                                    // Create badge element
                                    badge = document.createElement('span');
                                    badge.setAttribute('data-badge-count', dataKey);
                                    badge.className = 'ps-2 inline-flex items-center justify-center rounded-md border border-red-600/50 bg-red-50 px-2 py-1 text-xs font-medium text-red-700';
                                    navLink.appendChild(badge);
                                }
                                // Update badge count
                                badge.textContent = count;
                            } else if (badge) {
                                // Remove badge if count is 0
                                badge.remove();
                            }
                        });
                    } catch (error) {
                        console.warn('[Filament Badge Updater] Failed to fetch badge counts:', error);
                    }
                },

                destroy() {
                    if (this.pollInterval) {
                        clearInterval(this.pollInterval);
                    }
                }
            };
        }
    </script>
</div>
