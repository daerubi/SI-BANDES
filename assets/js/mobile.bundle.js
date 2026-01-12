// Enhanced mobile.bundle.js with Android native features
(function() {
    'use strict';
    
    // API Configuration
    const API_BASE_URL = 'http://ajarisi.rf.gd/api';
    
    // Credential Storage using native Android
    window.CredentialManager = {
        async save(username, password) {
            if (window.CredentialStorage) {
                try {
                    await window.CredentialStorage.saveCredentials({ username, password });
                    console.log('Credentials saved to Android storage');
                    return true;
                } catch (error) {
                    console.error('Failed to save credentials:', error);
                    return false;
                }
            } else {
                // Fallback to localStorage for web
                localStorage.setItem('saved_username', username);
                localStorage.setItem('saved_password', password);
                return true;
            }
        },
        
        async get() {
            if (window.CredentialStorage) {
                try {
                    const result = await window.CredentialStorage.getCredentials();
                    return result;
                } catch (error) {
                    console.error('Failed to get credentials:', error);
                    return { username: '', password: '', hasSaved: false };
                }
            } else {
                // Fallback to localStorage
                return {
                    username: localStorage.getItem('saved_username') || '',
                    password: localStorage.getItem('saved_password') || '',
                    hasSaved: !!localStorage.getItem('saved_username')
                };
            }
        },
        
        async clear() {
            if (window.CredentialStorage) {
                try {
                    await window.CredentialStorage.clearCredentials();
                    return true;
                } catch (error) {
                    console.error('Failed to clear credentials:', error);
                    return false;
                }
            } else {
                localStorage.removeItem('saved_username');
                localStorage.removeItem('saved_password');
                return true;
            }
        },
        
        async saveApiKey(apiKey) {
            if (window.CredentialStorage) {
                try {
                    await window.CredentialStorage.saveApiKey({ apiKey });
                    return true;
                } catch (error) {
                    console.error('Failed to save API key:', error);
                    return false;
                }
            } else {
                localStorage.setItem('api_key', apiKey);
                return true;
            }
        },
        
        async getApiKey() {
            if (window.CredentialStorage) {
                try {
                    const result = await window.CredentialStorage.getApiKey();
                    return result.apiKey;
                } catch (error) {
                    console.error('Failed to get API key:', error);
                    return null;
                }
            } else {
                return localStorage.getItem('api_key');
            }
        }
    };
    
    // Location Enforcer
    window.LocationManager = {
        async checkEnabled() {
            if (window.LocationEnforcer) {
                try {
                    const result = await window.LocationEnforcer.checkLocationEnabled();
                    return result;
                } catch (error) {
                    console.error('Failed to check location:', error);
                    return { enabled: false };
                }
            } else {
                // Web fallback
                return { enabled: 'geolocation' in navigator };
            }
        },
        
        async getCurrentPosition() {
            if (window.LocationEnforcer) {
                try {
                    const result = await window.LocationEnforcer.getCurrentLocation();
                    return {
                        latitude: result.latitude,
                        longitude: result.longitude,
                        accuracy: result.accuracy,
                        timestamp: result.timestamp
                    };
                } catch (error) {
                    console.error('Failed to get location:', error);
                    throw error;
                }
            } else {
                // Web fallback using Geolocation API
                return new Promise((resolve, reject) => {
                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            resolve({
                                latitude: position.coords.latitude,
                                longitude: position.coords.longitude,
                                accuracy: position.coords.accuracy,
                                timestamp: position.timestamp
                            });
                        },
                        (error) => reject(error),
                        { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
                    );
                });
            }
        },
        
        async enforceLocationForUpload() {
            const locationCheck = await this.checkEnabled();
            if (!locationCheck.enabled) {
                alert('GPS/Lokasi harus diaktifkan untuk upload foto. Silakan aktifkan di pengaturan perangkat Anda.');
                return null;
            }
            
            try {
                const position = await this.getCurrentPosition();
                return position;
            } catch (error) {
                alert('Gagal mendapatkan lokasi. Pastikan GPS aktif dan izin lokasi diberikan.');
                return null;
            }
        }
    };
    
    // Device Info
    window.DeviceManager = {
        async getDeviceId() {
            if (window.DeviceInfo) {
                try {
                    const result = await window.DeviceInfo.getDeviceId();
                    return result.deviceId;
                } catch (error) {
                    console.error('Failed to get device ID:', error);
                    return this.generateWebDeviceId();
                }
            } else {
                return this.generateWebDeviceId();
            }
        },
        
        generateWebDeviceId() {
            let deviceId = localStorage.getItem('web_device_id');
            if (!deviceId) {
                deviceId = 'web_' + Math.random().toString(36).substring(2) + Date.now().toString(36);
                localStorage.setItem('web_device_id', deviceId);
            }
            return deviceId;
        }
    };
    
    // API Client with authentication
    window.APIClient = {
        async login(username, password) {
            const deviceId = await window.DeviceManager.getDeviceId();
            
            try {
                const response = await fetch(`${API_BASE_URL}/auth.php?endpoint=login`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ username, password, device_id: deviceId })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Save API key
                    await window.CredentialManager.saveApiKey(data.data.api_key);
                    // Save credentials if requested
                    return data;
                } else {
                    throw new Error(data.message || 'Login failed');
                }
            } catch (error) {
                console.error('Login error:', error);
                throw error;
            }
        },
        
        async makeAuthenticatedRequest(url, options = {}) {
            const apiKey = await window.CredentialManager.getApiKey();
            
            if (!apiKey) {
                throw new Error('Not authenticated. Please login first.');
            }
            
            const headers = {
                'X-API-Key': apiKey,
                'Content-Type': 'application/json',
                ...options.headers
            };
            
            return fetch(url, { ...options, headers });
        }
    };
    
    // OCR Helper for KTP
    window.OCRHelper = {
        async extractNIKFromKTP(imageBase64) {
            // This would use Tesseract.js which is already loaded
            if (typeof Tesseract === 'undefined') {
                console.warn('Tesseract.js not loaded, skipping OCR');
                return null;
            }
            
            try {
                const result = await Tesseract.recognize(imageBase64, 'ind', {
                    logger: m => console.log(m)
                });
                
                const text = result.data.text;
                // Extract NIK (16 digits)
                const nikMatch = text.match(/\b\d{16}\b/);
                return nikMatch ? nikMatch[0] : null;
            } catch (error) {
                console.error('OCR error:', error);
                return null;
            }
        }
    };
    
    // Photo Upload with GPS tagging
    window.PhotoUploader = {
        async captureWithLocation(inputElement) {
            // Enforce location first
            const location = await window.LocationManager.enforceLocationForUpload();
            if (!location) {
                return null;
            }
            
            return new Promise((resolve) => {
                inputElement.addEventListener('change', async function(e) {
                    if (e.target.files && e.target.files[0]) {
                        const file = e.target.files[0];
                        const reader = new FileReader();
                        
                        reader.onload = function(event) {
                            resolve({
                                imageData: event.target.result,
                                location: location,
                                timestamp: Date.now()
                            });
                        };
                        
                        reader.readAsDataURL(file);
                    }
                }, { once: true });
                
                inputElement.click();
            });
        }
    };
    
    // Auto-login on app start
    document.addEventListener('DOMContentLoaded', async function() {
        // Check if on login page
        const isLoginPage = window.location.href.includes('page=login');
        
        if (isLoginPage) {
            const credentials = await window.CredentialManager.get();
            if (credentials.hasSaved) {
                // Auto-fill form
                const usernameInput = document.querySelector('input[name="username"]');
                const passwordInput = document.querySelector('input[name="password"]');
                
                if (usernameInput && passwordInput) {
                    usernameInput.value = credentials.username;
                    passwordInput.value = credentials.password;
                    console.log('Credentials auto-filled');
                }
            }
        }
    });
    
    console.log('SiBansos Desa Plus Mobile Bridge Loaded');
})();
