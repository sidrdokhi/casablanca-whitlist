/**
 * CasaBlanca RolePlay Whitelist System
 * Main JavaScript File
 */

// DOM Ready
document.addEventListener('DOMContentLoaded', function() {
    // Initialize form validation
    initializeFormValidation();
    
    // Initialize copy buttons
    initializeCopyButtons();
    
    // Initialize charts if on admin dashboard
    if (document.getElementById('statusPieChart')) {
        createPieChart();
        createBarChart();
    }
    
    // Smooth scrolling for anchor links
    initializeSmoothScrolling();
    
    // Form character counters
    initializeCharacterCounters();
});

/**
 * Initialize form validation
 */
function initializeFormValidation() {
    const form = document.getElementById('whitelistForm');
    if (!form) return;
    
    form.addEventListener('submit', function(event) {
        let isValid = true;
        const errors = [];
        
        // Validate age
        const age = parseInt(document.getElementById('age').value);
        if (age < 16 || age > 100) {
            errors.push('You must be between 16 and 100 years old.');
            isValid = false;
        }
        
        // Validate RP age
        const rpAge = parseInt(document.getElementById('rp_age').value);
        if (rpAge < 18 || rpAge > 80) {
            errors.push('RP Age must be between 18 and 80 years.');
            isValid = false;
        }
        
        // Validate MTA Serial (basic validation)
        const mtaSerial = document.getElementById('mta_serial').value.trim();
        if (mtaSerial.length < 10) {
            errors.push('MTA Serial appears to be invalid. Make sure you typed it correctly.');
            isValid = false;
        }
        
        // Validate text area lengths
        const textareas = ['hrp_experience', 'rp_experience', 'motivation'];
        textareas.forEach(id => {
            const textarea = document.getElementById(id);
            if (textarea.value.trim().length < 20) {
                errors.push(`Please provide more details in "${textarea.previousElementSibling.textContent}"`);
                isValid = false;
            }
        });
        
        // Check terms agreement
        if (!document.getElementById('terms').checked) {
            errors.push('You must agree to the terms and conditions.');
            isValid = false;
        }
        
        // Display errors if any
        if (!isValid) {
            event.preventDefault();
            showFormErrors(errors);
        }
    });
}

/**
 * Display form errors
 */
function showFormErrors(errors) {
    // Remove existing error display
    const existingErrors = document.querySelector('.form-errors');
    if (existingErrors) {
        existingErrors.remove();
    }
    
    // Create error container
    const errorContainer = document.createElement('div');
    errorContainer.className = 'form-errors';
    errorContainer.style.cssText = `
        background: rgba(231, 76, 60, 0.2);
        border-left: 4px solid var(--accent);
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 5px;
    `;
    
    // Create error header
    const errorHeader = document.createElement('h4');
    errorHeader.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Please fix the following errors:';
    errorHeader.style.cssText = 'color: var(--accent); margin-bottom: 10px;';
    errorContainer.appendChild(errorHeader);
    
    // Create error list
    const errorList = document.createElement('ul');
    errorList.style.cssText = 'margin: 0; padding-left: 20px;';
    
    errors.forEach(error => {
        const listItem = document.createElement('li');
        listItem.textContent = error;
        listItem.style.cssText = 'margin-bottom: 5px; color: var(--light);';
        errorList.appendChild(listItem);
    });
    
    errorContainer.appendChild(errorList);
    
    // Insert before form
    const form = document.getElementById('whitelistForm');
    form.parentNode.insertBefore(errorContainer, form);
    
    // Scroll to errors
    errorContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

/**
 * Initialize copy buttons
 */
function initializeCopyButtons() {
    const copyButtons = document.querySelectorAll('.copy-btn');
    copyButtons.forEach(button => {
        button.addEventListener('click', function() {
            const text = this.getAttribute('data-copy') || 
                        this.previousElementSibling?.textContent ||
                        document.querySelector('.server-ip')?.textContent;
            
            if (text) {
                copyToClipboard(text);
                
                // Show success feedback
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="fas fa-check"></i> Copied!';
                this.style.background = 'var(--success)';
                
                setTimeout(() => {
                    this.innerHTML = originalText;
                    this.style.background = '';
                }, 2000);
            }
        });
    });
}

/**
 * Copy text to clipboard
 */
function copyToClipboard(text) {
    // Create a temporary textarea element
    const textarea = document.createElement('textarea');
    textarea.value = text;
    textarea.style.position = 'fixed';
    textarea.style.opacity = '0';
    document.body.appendChild(textarea);
    
    // Select and copy
    textarea.select();
    textarea.setSelectionRange(0, 99999); // For mobile devices
    
    try {
        document.execCommand('copy');
        console.log('Text copied to clipboard:', text);
    } catch (err) {
        console.error('Failed to copy text:', err);
    }
    
    // Clean up
    document.body.removeChild(textarea);
}

/**
 * Create pie chart for application status
 */
function createPieChart() {
    const chartContainer = document.getElementById('statusPieChart');
    if (!chartContainer) return;
    
    // Get data from global variable (set in dashboard.php)
    if (!window.statusData) return;
    
    const { accepted, rejected, pending } = window.statusData;
    const total = accepted + rejected + pending;
    
    // Don't show chart if no data
    if (total === 0) {
        chartContainer.innerHTML = `
            <div style="text-align: center; padding: 50px; color: var(--gray);">
                <i class="fas fa-chart-pie" style="font-size: 3rem; margin-bottom: 15px;"></i>
                <p>No application data available yet</p>
            </div>
        `;
        return;
    }
    
    // Calculate percentages and degrees
    const acceptedPercent = (accepted / total) * 100;
    const rejectedPercent = (rejected / total) * 100;
    const pendingPercent = (pending / total) * 100;
    
    const acceptedDegrees = (acceptedPercent / 100) * 360;
    const rejectedDegrees = (rejectedPercent / 100) * 360;
    const pendingDegrees = (pendingPercent / 100) * 360;
    
    // Create pie chart HTML
    chartContainer.innerHTML = `
        <div class="pie-slice">
            <div class="slice accepted" style="
                background: var(--success);
                transform: rotate(${acceptedDegrees}deg);
                clip-path: polygon(50% 50%, 50% 0%, ${acceptedDegrees > 180 ? '100% 0%, 100% 100%, 0% 100%, 0% 0%' : '100% 0%'});
            "></div>
            <div class="slice rejected" style="
                background: var(--accent);
                transform: rotate(${acceptedDegrees + rejectedDegrees}deg);
                clip-path: polygon(50% 50%, 50% 0%, ${rejectedDegrees > 180 ? '100% 0%, 100% 100%, 0% 100%, 0% 0%' : '100% 0%'});
            "></div>
            <div class="slice pending" style="
                background: var(--warning);
                transform: rotate(${acceptedDegrees + rejectedDegrees + pendingDegrees}deg);
                clip-path: polygon(50% 50%, 50% 0%, ${pendingDegrees > 180 ? '100% 0%, 100% 100%, 0% 100%, 0% 0%' : '100% 0%'});
            "></div>
        </div>
        <div class="pie-legend">
            <div class="legend-item">
                <div class="legend-color" style="background: var(--success);"></div>
                <span>Accepted: ${accepted} (${acceptedPercent.toFixed(1)}%)</span>
            </div>
            <div class="legend-item">
                <div class="legend-color" style="background: var(--accent);"></div>
                <span>Rejected: ${rejected} (${rejectedPercent.toFixed(1)}%)</span>
            </div>
            <div class="legend-item">
                <div class="legend-color" style="background: var(--warning);"></div>
                <span>Pending: ${pending} (${pendingPercent.toFixed(1)}%)</span>
            </div>
        </div>
    `;
}

/**
 * Create bar chart for daily applications
 */
function createBarChart() {
    const chartContainer = document.getElementById('dailyBarChart');
    if (!chartContainer) return;
    
    // Get data from global variables (set in dashboard.php)
    if (!window.dailyData || !window.dailyLabels) return;
    
    const data = window.dailyData;
    const labels = window.dailyLabels;
    const maxValue = Math.max(...data);
    
    // Don't show chart if no data
    if (maxValue === 0) {
        chartContainer.innerHTML = `
            <div style="text-align: center; padding: 50px; color: var(--gray);">
                <i class="fas fa-chart-bar" style="font-size: 3rem; margin-bottom: 15px;"></i>
                <p>No daily application data available yet</p>
            </div>
        `;
        return;
    }
    
    // Create bar chart HTML
    chartContainer.innerHTML = '';
    
    data.forEach((value, index) => {
        const barHeight = maxValue > 0 ? (value / maxValue) * 100 : 0;
        const date = new Date(labels[index]);
        const dayName = date.toLocaleDateString('en-US', { weekday: 'short' });
        const dayNumber = date.getDate();
        
        const barContainer = document.createElement('div');
        barContainer.className = 'bar-container';
        barContainer.innerHTML = `
            <div class="bar" style="height: ${barHeight}%;" title="${value} applications">
                <span class="bar-value">${value}</span>
            </div>
            <div class="bar-label">
                <div>${dayName}</div>
                <div><strong>${dayNumber}</strong></div>
            </div>
        `;
        
        chartContainer.appendChild(barContainer);
    });
}

/**
 * Initialize smooth scrolling for anchor links
 */
function initializeSmoothScrolling() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 100,
                    behavior: 'smooth'
                });
            }
        });
    });
}

/**
 * Initialize character counters for textareas
 */
function initializeCharacterCounters() {
    const textareas = document.querySelectorAll('textarea[required]');
    textareas.forEach(textarea => {
        const counter = document.createElement('div');
        counter.className = 'char-counter';
        counter.style.cssText = `
            font-size: 0.8rem;
            color: var(--gray);
            text-align: right;
            margin-top: 5px;
        `;
        
        textarea.parentNode.appendChild(counter);
        
        const updateCounter = () => {
            const length = textarea.value.length;
            counter.textContent = `${length} characters`;
            
            if (length < 20) {
                counter.style.color = 'var(--accent)';
            } else if (length < 100) {
                counter.style.color = 'var(--warning)';
            } else {
                counter.style.color = 'var(--success)';
            }
        };
        
        textarea.addEventListener('input', updateCounter);
        updateCounter(); // Initial update
    });
}

/**
 * Format date for display
 */
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

/**
 * Show loading overlay
 */
function showLoading(message = 'Loading...') {
    let overlay = document.getElementById('loadingOverlay');
    
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.id = 'loadingOverlay';
        overlay.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            color: white;
            font-size: 1.2rem;
        `;
        document.body.appendChild(overlay);
    }
    
    overlay.innerHTML = `
        <div class="spinner" style="
            width: 50px;
            height: 50px;
            border: 5px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: var(--secondary);
            animation: spin 1s ease-in-out infinite;
            margin-bottom: 20px;
        "></div>
        <p>${message}</p>
    `;
    
    // Add spinner animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    `;
    overlay.appendChild(style);
    
    overlay.style.display = 'flex';
}

/**
 * Hide loading overlay
 */
function hideLoading() {
    const overlay = document.getElementById('loadingOverlay');
    if (overlay) {
        overlay.style.display = 'none';
    }
}

/**
 * Debounce function for performance
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Export functions for use in other scripts
window.CasaBlanca = window.CasaBlanca || {};
window.CasaBlanca.Utils = {
    copyToClipboard,
    formatDate,
    showLoading,
    hideLoading,
    debounce
};