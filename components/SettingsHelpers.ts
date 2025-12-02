/**
 * Settings Helper Functions
 * Utility functions for managing settings in the Boarding House Management System
 */

// Types
export interface PropertySettings {
  propertyName: string;
  propertyAddress: string;
  propertyPhone: string;
  propertyEmail: string;
  propertyDescription: string;
  checkInTime: string;
  checkOutTime: string;
  currency: string;
  timezone: string;
  logoUrl?: string;
}

export interface AccountSettings {
  fullName: string;
  email: string;
  phone: string;
  occupation?: string;
  emergencyContact?: string;
  emergencyPhone?: string;
  avatarUrl?: string;
}

export interface NotificationSettings {
  channels: {
    email: boolean;
    sms: boolean;
    push: boolean;
  };
  types: {
    newBooking?: boolean;
    paymentReceived?: boolean;
    paymentReminders?: boolean;
    maintenanceRequest?: boolean;
    maintenanceUpdates?: boolean;
    tenantMessage?: boolean;
    messageNotifications?: boolean;
    announcements?: boolean;
    systemUpdates: boolean;
    marketingEmails?: boolean;
  };
}

export interface SecuritySettings {
  twoFactorAuth: boolean;
  loginAlerts: boolean;
  sessionTimeout: string;
  activeSessions: Session[];
}

export interface Session {
  id: string;
  device: string;
  location: string;
  lastActive: string;
  isCurrent: boolean;
}

export interface PaymentSettings {
  autoPayment?: boolean;
  autoPayEnabled?: boolean;
  preferredMethod: string;
  lateFee?: {
    enabled: boolean;
    amount: number;
    gracePeriod: number;
  };
  acceptedMethods?: {
    cash: boolean;
    bank: boolean;
    card: boolean;
    paypal: boolean;
  };
  savedCards?: PaymentCard[];
}

export interface PaymentCard {
  id: number;
  type: string;
  last4: string;
  expiry: string;
  isDefault: boolean;
}

export interface AppearanceSettings {
  theme: 'light' | 'dark' | 'auto';
  language: string;
  dateFormat: string;
}

// Local Storage Keys
const STORAGE_KEYS = {
  PROPERTY_SETTINGS: 'boardinghub_property_settings',
  ACCOUNT_SETTINGS: 'boardinghub_account_settings',
  NOTIFICATION_SETTINGS: 'boardinghub_notification_settings',
  SECURITY_SETTINGS: 'boardinghub_security_settings',
  PAYMENT_SETTINGS: 'boardinghub_payment_settings',
  APPEARANCE_SETTINGS: 'boardinghub_appearance_settings',
};

// Property Settings Functions
export const savePropertySettings = (settings: PropertySettings): void => {
  try {
    localStorage.setItem(STORAGE_KEYS.PROPERTY_SETTINGS, JSON.stringify(settings));
  } catch (error) {
    console.error('Error saving property settings:', error);
  }
};

export const loadPropertySettings = (): PropertySettings | null => {
  try {
    const stored = localStorage.getItem(STORAGE_KEYS.PROPERTY_SETTINGS);
    return stored ? JSON.parse(stored) : null;
  } catch (error) {
    console.error('Error loading property settings:', error);
    return null;
  }
};

// Account Settings Functions
export const saveAccountSettings = (settings: AccountSettings): void => {
  try {
    localStorage.setItem(STORAGE_KEYS.ACCOUNT_SETTINGS, JSON.stringify(settings));
  } catch (error) {
    console.error('Error saving account settings:', error);
  }
};

export const loadAccountSettings = (): AccountSettings | null => {
  try {
    const stored = localStorage.getItem(STORAGE_KEYS.ACCOUNT_SETTINGS);
    return stored ? JSON.parse(stored) : null;
  } catch (error) {
    console.error('Error loading account settings:', error);
    return null;
  }
};

// Notification Settings Functions
export const saveNotificationSettings = (settings: NotificationSettings): void => {
  try {
    localStorage.setItem(STORAGE_KEYS.NOTIFICATION_SETTINGS, JSON.stringify(settings));
  } catch (error) {
    console.error('Error saving notification settings:', error);
  }
};

export const loadNotificationSettings = (): NotificationSettings | null => {
  try {
    const stored = localStorage.getItem(STORAGE_KEYS.NOTIFICATION_SETTINGS);
    return stored ? JSON.parse(stored) : null;
  } catch (error) {
    console.error('Error loading notification settings:', error);
    return null;
  }
};

// Security Settings Functions
export const saveSecuritySettings = (settings: SecuritySettings): void => {
  try {
    localStorage.setItem(STORAGE_KEYS.SECURITY_SETTINGS, JSON.stringify(settings));
  } catch (error) {
    console.error('Error saving security settings:', error);
  }
};

export const loadSecuritySettings = (): SecuritySettings | null => {
  try {
    const stored = localStorage.getItem(STORAGE_KEYS.SECURITY_SETTINGS);
    return stored ? JSON.parse(stored) : null;
  } catch (error) {
    console.error('Error loading security settings:', error);
    return null;
  }
};

// Payment Settings Functions
export const savePaymentSettings = (settings: PaymentSettings): void => {
  try {
    localStorage.setItem(STORAGE_KEYS.PAYMENT_SETTINGS, JSON.stringify(settings));
  } catch (error) {
    console.error('Error saving payment settings:', error);
  }
};

export const loadPaymentSettings = (): PaymentSettings | null => {
  try {
    const stored = localStorage.getItem(STORAGE_KEYS.PAYMENT_SETTINGS);
    return stored ? JSON.parse(stored) : null;
  } catch (error) {
    console.error('Error loading payment settings:', error);
    return null;
  }
};

// Appearance Settings Functions
export const saveAppearanceSettings = (settings: AppearanceSettings): void => {
  try {
    localStorage.setItem(STORAGE_KEYS.APPEARANCE_SETTINGS, JSON.stringify(settings));
    applyTheme(settings.theme);
  } catch (error) {
    console.error('Error saving appearance settings:', error);
  }
};

export const loadAppearanceSettings = (): AppearanceSettings | null => {
  try {
    const stored = localStorage.getItem(STORAGE_KEYS.APPEARANCE_SETTINGS);
    return stored ? JSON.parse(stored) : null;
  } catch (error) {
    console.error('Error loading appearance settings:', error);
    return null;
  }
};

// Theme Application
export const applyTheme = (theme: 'light' | 'dark' | 'auto'): void => {
  const root = document.documentElement;
  
  if (theme === 'auto') {
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    theme = prefersDark ? 'dark' : 'light';
  }
  
  if (theme === 'dark') {
    root.classList.add('dark');
  } else {
    root.classList.remove('dark');
  }
};

// Password Validation
export const validatePassword = (password: string): {
  isValid: boolean;
  errors: string[];
} => {
  const errors: string[] = [];
  
  if (password.length < 8) {
    errors.push('Password must be at least 8 characters long');
  }
  
  if (!/[A-Z]/.test(password)) {
    errors.push('Password must contain at least one uppercase letter');
  }
  
  if (!/[a-z]/.test(password)) {
    errors.push('Password must contain at least one lowercase letter');
  }
  
  if (!/[0-9]/.test(password)) {
    errors.push('Password must contain at least one number');
  }
  
  if (!/[!@#$%^&*(),.?":{}|<>]/.test(password)) {
    errors.push('Password must contain at least one special character');
  }
  
  return {
    isValid: errors.length === 0,
    errors
  };
};

// Email Validation
export const validateEmail = (email: string): boolean => {
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return emailRegex.test(email);
};

// Phone Validation
export const validatePhone = (phone: string): boolean => {
  const phoneRegex = /^[\d\s\-\+\(\)]+$/;
  return phoneRegex.test(phone) && phone.replace(/\D/g, '').length >= 10;
};

// Format Currency
export const formatCurrency = (amount: number, currency: string = 'USD'): string => {
  const symbols: { [key: string]: string } = {
    USD: '$',
    EUR: '€',
    GBP: '£',
    PHP: '₱'
  };
  
  return `${symbols[currency] || '$'}${amount.toFixed(2)}`;
};

// Format Date
export const formatDate = (date: Date, format: string = 'MM/DD/YYYY'): string => {
  const d = new Date(date);
  const month = String(d.getMonth() + 1).padStart(2, '0');
  const day = String(d.getDate()).padStart(2, '0');
  const year = d.getFullYear();
  
  switch (format) {
    case 'DD/MM/YYYY':
      return `${day}/${month}/${year}`;
    case 'YYYY-MM-DD':
      return `${year}-${month}-${day}`;
    default: // MM/DD/YYYY
      return `${month}/${day}/${year}`;
  }
};

// Export All Settings
export const exportAllSettings = (): string => {
  const allSettings = {
    property: loadPropertySettings(),
    account: loadAccountSettings(),
    notifications: loadNotificationSettings(),
    security: loadSecuritySettings(),
    payment: loadPaymentSettings(),
    appearance: loadAppearanceSettings(),
    exportDate: new Date().toISOString()
  };
  
  return JSON.stringify(allSettings, null, 2);
};

// Import All Settings
export const importAllSettings = (jsonString: string): boolean => {
  try {
    const settings = JSON.parse(jsonString);
    
    if (settings.property) savePropertySettings(settings.property);
    if (settings.account) saveAccountSettings(settings.account);
    if (settings.notifications) saveNotificationSettings(settings.notifications);
    if (settings.security) saveSecuritySettings(settings.security);
    if (settings.payment) savePaymentSettings(settings.payment);
    if (settings.appearance) saveAppearanceSettings(settings.appearance);
    
    return true;
  } catch (error) {
    console.error('Error importing settings:', error);
    return false;
  }
};

// Clear All Settings
export const clearAllSettings = (): void => {
  Object.values(STORAGE_KEYS).forEach(key => {
    localStorage.removeItem(key);
  });
};

// Session Management
export const revokeSession = (sessionId: string): void => {
  // In a real application, this would make an API call to revoke the session
  console.log('Revoking session:', sessionId);
};

export const getActiveSessions = (): Session[] => {
  // In a real application, this would fetch from an API
  return [
    {
      id: '1',
      device: 'Chrome on Windows',
      location: 'New York, USA',
      lastActive: 'Active now',
      isCurrent: true
    },
    {
      id: '2',
      device: 'Safari on iPhone',
      location: 'New York, USA',
      lastActive: '2 hours ago',
      isCurrent: false
    }
  ];
};

// Two-Factor Authentication
export const setup2FA = async (): Promise<{ qrCode: string; secret: string }> => {
  // In a real application, this would make an API call to generate 2FA secret
  return {
    qrCode: 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==',
    secret: 'JBSWY3DPEHPK3PXP'
  };
};

export const verify2FACode = async (code: string): Promise<boolean> => {
  // In a real application, this would verify the code with the backend
  return code.length === 6 && /^\d+$/.test(code);
};

// Payment Card Management
export const addPaymentCard = (card: Omit<PaymentCard, 'id'>): PaymentCard => {
  const newCard: PaymentCard = {
    ...card,
    id: Date.now()
  };
  
  return newCard;
};

export const removePaymentCard = (cardId: number, cards: PaymentCard[]): PaymentCard[] => {
  return cards.filter(card => card.id !== cardId);
};

export const setDefaultCard = (cardId: number, cards: PaymentCard[]): PaymentCard[] => {
  return cards.map(card => ({
    ...card,
    isDefault: card.id === cardId
  }));
};

// Notification Preference Helpers
export const getNotificationSummary = (settings: NotificationSettings): string => {
  const enabledChannels = Object.entries(settings.channels)
    .filter(([_, enabled]) => enabled)
    .map(([channel]) => channel);
  
  const enabledTypes = Object.entries(settings.types)
    .filter(([_, enabled]) => enabled).length;
  
  return `${enabledChannels.length} channel(s), ${enabledTypes} notification type(s)`;
};

// Timezone Helpers
export const getTimezoneOffset = (timezone: string): string => {
  try {
    const now = new Date();
    const tzString = now.toLocaleString('en-US', { timeZone: timezone });
    const offset = now.getTimezoneOffset();
    const hours = Math.floor(Math.abs(offset) / 60);
    const minutes = Math.abs(offset) % 60;
    const sign = offset > 0 ? '-' : '+';
    return `GMT${sign}${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}`;
  } catch (error) {
    return 'GMT+00:00';
  }
};

// Settings Change Detection
export const hasSettingsChanged = <T extends object>(
  original: T,
  modified: T
): boolean => {
  return JSON.stringify(original) !== JSON.stringify(modified);
};

// Backup Settings to File
export const downloadSettingsBackup = (): void => {
  const settings = exportAllSettings();
  const blob = new Blob([settings], { type: 'application/json' });
  const url = URL.createObjectURL(blob);
  const link = document.createElement('a');
  link.href = url;
  link.download = `boardinghub-settings-${new Date().toISOString().split('T')[0]}.json`;
  document.body.appendChild(link);
  link.click();
  document.body.removeChild(link);
  URL.revokeObjectURL(url);
};

// Restore Settings from File
export const uploadSettingsBackup = (file: File): Promise<boolean> => {
  return new Promise((resolve, reject) => {
    const reader = new FileReader();
    
    reader.onload = (e) => {
      try {
        const content = e.target?.result as string;
        const success = importAllSettings(content);
        resolve(success);
      } catch (error) {
        reject(error);
      }
    };
    
    reader.onerror = () => reject(reader.error);
    reader.readAsText(file);
  });
};
