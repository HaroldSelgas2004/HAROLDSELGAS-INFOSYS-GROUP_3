import { useState } from 'react';
import { Building2, User, Bell, Lock, CreditCard, Globe, Shield, Mail, Smartphone, Palette, DollarSign, Save, Upload, Eye, EyeOff } from 'lucide-react';
import { Button } from './ui/button';
import { Input } from './ui/input';
import { Label } from './ui/label';
import { Switch } from './ui/switch';
import { Card } from './ui/card';
import { Tabs, TabsContent, TabsList, TabsTrigger } from './ui/tabs';
import { Separator } from './ui/separator';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from './ui/select';
import { Textarea } from './ui/textarea';
import { Avatar, AvatarFallback } from './ui/avatar';
import { Badge } from './ui/badge';
import { toast } from 'sonner@2.0.3';

export function LandlordSettings() {
  const [showPassword, setShowPassword] = useState(false);
  const [showNewPassword, setShowNewPassword] = useState(false);
  
  // Property Settings State
  const [propertyName, setPropertyName] = useState('Sunset Boarding House');
  const [propertyAddress, setPropertyAddress] = useState('123 Main Street, Springfield');
  const [propertyPhone, setPropertyPhone] = useState('+1 (555) 123-4567');
  const [propertyEmail, setPropertyEmail] = useState('contact@sunsetboarding.com');
  const [propertyDescription, setPropertyDescription] = useState('Modern boarding house with excellent amenities and 24/7 security.');
  const [checkInTime, setCheckInTime] = useState('14:00');
  const [checkOutTime, setCheckOutTime] = useState('12:00');
  const [currency, setCurrency] = useState('USD');
  const [timezone, setTimezone] = useState('America/New_York');

  // Account Settings State
  const [fullName, setFullName] = useState('Sarah Johnson');
  const [email, setEmail] = useState('sarah.landlord@email.com');
  const [phone, setPhone] = useState('+1 (555) 987-6543');
  const [currentPassword, setCurrentPassword] = useState('');
  const [newPassword, setNewPassword] = useState('');
  const [confirmPassword, setConfirmPassword] = useState('');

  // Notification Settings State
  const [emailNotifications, setEmailNotifications] = useState(true);
  const [smsNotifications, setSmsNotifications] = useState(false);
  const [pushNotifications, setPushNotifications] = useState(true);
  const [newBooking, setNewBooking] = useState(true);
  const [paymentReceived, setPaymentReceived] = useState(true);
  const [maintenanceRequest, setMaintenanceRequest] = useState(true);
  const [tenantMessage, setTenantMessage] = useState(true);
  const [systemUpdates, setSystemUpdates] = useState(false);
  const [marketingEmails, setMarketingEmails] = useState(false);

  // Security Settings State
  const [twoFactorAuth, setTwoFactorAuth] = useState(false);
  const [loginAlerts, setLoginAlerts] = useState(true);
  const [sessionTimeout, setSessionTimeout] = useState('30');

  // Payment Settings State
  const [autoPayment, setAutoPayment] = useState(true);
  const [lateFeeEnabled, setLateFeeEnabled] = useState(true);
  const [lateFeeAmount, setLateFeeAmount] = useState('50');
  const [lateFeeGracePeriod, setLateFeeGracePeriod] = useState('3');
  const [paymentMethods, setPaymentMethods] = useState({
    cash: true,
    bank: true,
    card: true,
    paypal: false
  });

  // Appearance Settings State
  const [theme, setTheme] = useState('dark');
  const [language, setLanguage] = useState('en');
  const [dateFormat, setDateFormat] = useState('MM/DD/YYYY');

  const handleSavePropertySettings = () => {
    // Save property settings logic
    toast.success('Property settings saved successfully!');
  };

  const handleSaveAccountSettings = () => {
    if (newPassword && newPassword !== confirmPassword) {
      toast.error('New passwords do not match!');
      return;
    }
    // Save account settings logic
    toast.success('Account settings updated successfully!');
    setCurrentPassword('');
    setNewPassword('');
    setConfirmPassword('');
  };

  const handleSaveNotificationSettings = () => {
    // Save notification settings logic
    toast.success('Notification preferences saved!');
  };

  const handleSaveSecuritySettings = () => {
    // Save security settings logic
    toast.success('Security settings updated!');
  };

  const handleSavePaymentSettings = () => {
    // Save payment settings logic
    toast.success('Payment settings saved!');
  };

  const handleSaveAppearanceSettings = () => {
    // Save appearance settings logic
    toast.success('Appearance settings saved!');
  };

  return (
    <div className="space-y-6">
      <div>
        <h2 className="text-gray-800 mb-1">Settings</h2>
        <p className="text-gray-600 text-sm">Manage your boarding house and account preferences</p>
      </div>

      <Tabs defaultValue="property" className="w-full">
        <TabsList className="grid w-full grid-cols-3 lg:grid-cols-6 bg-white border border-gray-200">
          <TabsTrigger value="property" className="gap-2">
            <Building2 className="w-4 h-4" />
            <span className="hidden sm:inline">Property</span>
          </TabsTrigger>
          <TabsTrigger value="account" className="gap-2">
            <User className="w-4 h-4" />
            <span className="hidden sm:inline">Account</span>
          </TabsTrigger>
          <TabsTrigger value="notifications" className="gap-2">
            <Bell className="w-4 h-4" />
            <span className="hidden sm:inline">Notifications</span>
          </TabsTrigger>
          <TabsTrigger value="security" className="gap-2">
            <Shield className="w-4 h-4" />
            <span className="hidden sm:inline">Security</span>
          </TabsTrigger>
          <TabsTrigger value="payment" className="gap-2">
            <DollarSign className="w-4 h-4" />
            <span className="hidden sm:inline">Payment</span>
          </TabsTrigger>
          <TabsTrigger value="appearance" className="gap-2">
            <Palette className="w-4 h-4" />
            <span className="hidden sm:inline">Appearance</span>
          </TabsTrigger>
        </TabsList>

        {/* Property Settings */}
        <TabsContent value="property" className="space-y-4 mt-6">
          <Card className="p-6 bg-white border-gray-200">
            <div className="flex items-center gap-4 mb-6">
              <div className="w-20 h-20 rounded-lg bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center">
                <Building2 className="w-10 h-10 text-white" />
              </div>
              <div className="flex-1">
                <h3 className="text-gray-800 mb-1">Property Information</h3>
                <p className="text-sm text-gray-600">Update your boarding house details and settings</p>
              </div>
              <Button variant="outline" className="gap-2">
                <Upload className="w-4 h-4" />
                Upload Logo
              </Button>
            </div>

            <Separator className="mb-6" />

            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div className="space-y-2">
                <Label htmlFor="propertyName">Property Name</Label>
                <Input
                  id="propertyName"
                  value={propertyName}
                  onChange={(e) => setPropertyName(e.target.value)}
                  placeholder="Enter property name"
                />
              </div>

              <div className="space-y-2">
                <Label htmlFor="propertyPhone">Phone Number</Label>
                <Input
                  id="propertyPhone"
                  value={propertyPhone}
                  onChange={(e) => setPropertyPhone(e.target.value)}
                  placeholder="Enter phone number"
                />
              </div>

              <div className="space-y-2 md:col-span-2">
                <Label htmlFor="propertyAddress">Address</Label>
                <Input
                  id="propertyAddress"
                  value={propertyAddress}
                  onChange={(e) => setPropertyAddress(e.target.value)}
                  placeholder="Enter full address"
                />
              </div>

              <div className="space-y-2">
                <Label htmlFor="propertyEmail">Contact Email</Label>
                <Input
                  id="propertyEmail"
                  type="email"
                  value={propertyEmail}
                  onChange={(e) => setPropertyEmail(e.target.value)}
                  placeholder="Enter email address"
                />
              </div>

              <div className="space-y-2">
                <Label htmlFor="timezone">Timezone</Label>
                <Select value={timezone} onValueChange={setTimezone}>
                  <SelectTrigger id="timezone">
                    <SelectValue />
                  </SelectTrigger>
                  <SelectContent>
                    <SelectItem value="America/New_York">Eastern Time (ET)</SelectItem>
                    <SelectItem value="America/Chicago">Central Time (CT)</SelectItem>
                    <SelectItem value="America/Denver">Mountain Time (MT)</SelectItem>
                    <SelectItem value="America/Los_Angeles">Pacific Time (PT)</SelectItem>
                  </SelectContent>
                </Select>
              </div>

              <div className="space-y-2 md:col-span-2">
                <Label htmlFor="propertyDescription">Description</Label>
                <Textarea
                  id="propertyDescription"
                  value={propertyDescription}
                  onChange={(e) => setPropertyDescription(e.target.value)}
                  placeholder="Describe your property..."
                  rows={4}
                />
              </div>

              <div className="space-y-2">
                <Label htmlFor="checkInTime">Check-in Time</Label>
                <Input
                  id="checkInTime"
                  type="time"
                  value={checkInTime}
                  onChange={(e) => setCheckInTime(e.target.value)}
                />
              </div>

              <div className="space-y-2">
                <Label htmlFor="checkOutTime">Check-out Time</Label>
                <Input
                  id="checkOutTime"
                  type="time"
                  value={checkOutTime}
                  onChange={(e) => setCheckOutTime(e.target.value)}
                />
              </div>

              <div className="space-y-2">
                <Label htmlFor="currency">Currency</Label>
                <Select value={currency} onValueChange={setCurrency}>
                  <SelectTrigger id="currency">
                    <SelectValue />
                  </SelectTrigger>
                  <SelectContent>
                    <SelectItem value="USD">USD ($)</SelectItem>
                    <SelectItem value="EUR">EUR (€)</SelectItem>
                    <SelectItem value="GBP">GBP (£)</SelectItem>
                    <SelectItem value="PHP">PHP (₱)</SelectItem>
                  </SelectContent>
                </Select>
              </div>
            </div>

            <div className="flex justify-end mt-6">
              <Button onClick={handleSavePropertySettings} className="gap-2">
                <Save className="w-4 h-4" />
                Save Property Settings
              </Button>
            </div>
          </Card>
        </TabsContent>

        {/* Account Settings */}
        <TabsContent value="account" className="space-y-4 mt-6">
          <Card className="p-6 bg-white border-gray-200">
            <div className="flex items-center gap-4 mb-6">
              <Avatar className="w-20 h-20">
                <AvatarFallback className="bg-gradient-to-br from-purple-500 to-purple-600 text-white text-2xl">
                  SJ
                </AvatarFallback>
              </Avatar>
              <div className="flex-1">
                <h3 className="text-gray-800 mb-1">Account Information</h3>
                <p className="text-sm text-gray-600">Manage your personal account details</p>
              </div>
              <Button variant="outline" className="gap-2">
                <Upload className="w-4 h-4" />
                Change Photo
              </Button>
            </div>

            <Separator className="mb-6" />

            <div className="space-y-6">
              <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div className="space-y-2">
                  <Label htmlFor="fullName">Full Name</Label>
                  <Input
                    id="fullName"
                    value={fullName}
                    onChange={(e) => setFullName(e.target.value)}
                    placeholder="Enter your full name"
                  />
                </div>

                <div className="space-y-2">
                  <Label htmlFor="phone">Phone Number</Label>
                  <Input
                    id="phone"
                    value={phone}
                    onChange={(e) => setPhone(e.target.value)}
                    placeholder="Enter phone number"
                  />
                </div>

                <div className="space-y-2 md:col-span-2">
                  <Label htmlFor="email">Email Address</Label>
                  <Input
                    id="email"
                    type="email"
                    value={email}
                    onChange={(e) => setEmail(e.target.value)}
                    placeholder="Enter email address"
                  />
                </div>
              </div>

              <Separator />

              <div>
                <h4 className="text-gray-800 mb-4">Change Password</h4>
                <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                  <div className="space-y-2 md:col-span-2">
                    <Label htmlFor="currentPassword">Current Password</Label>
                    <div className="relative">
                      <Input
                        id="currentPassword"
                        type={showPassword ? "text" : "password"}
                        value={currentPassword}
                        onChange={(e) => setCurrentPassword(e.target.value)}
                        placeholder="Enter current password"
                      />
                      <Button
                        type="button"
                        variant="ghost"
                        size="sm"
                        className="absolute right-0 top-0 h-full px-3 hover:bg-transparent"
                        onClick={() => setShowPassword(!showPassword)}
                      >
                        {showPassword ? <EyeOff className="w-4 h-4" /> : <Eye className="w-4 h-4" />}
                      </Button>
                    </div>
                  </div>

                  <div className="space-y-2">
                    <Label htmlFor="newPassword">New Password</Label>
                    <div className="relative">
                      <Input
                        id="newPassword"
                        type={showNewPassword ? "text" : "password"}
                        value={newPassword}
                        onChange={(e) => setNewPassword(e.target.value)}
                        placeholder="Enter new password"
                      />
                      <Button
                        type="button"
                        variant="ghost"
                        size="sm"
                        className="absolute right-0 top-0 h-full px-3 hover:bg-transparent"
                        onClick={() => setShowNewPassword(!showNewPassword)}
                      >
                        {showNewPassword ? <EyeOff className="w-4 h-4" /> : <Eye className="w-4 h-4" />}
                      </Button>
                    </div>
                  </div>

                  <div className="space-y-2">
                    <Label htmlFor="confirmPassword">Confirm New Password</Label>
                    <Input
                      id="confirmPassword"
                      type="password"
                      value={confirmPassword}
                      onChange={(e) => setConfirmPassword(e.target.value)}
                      placeholder="Confirm new password"
                    />
                  </div>
                </div>
              </div>
            </div>

            <div className="flex justify-end mt-6">
              <Button onClick={handleSaveAccountSettings} className="gap-2">
                <Save className="w-4 h-4" />
                Save Account Settings
              </Button>
            </div>
          </Card>
        </TabsContent>

        {/* Notification Settings */}
        <TabsContent value="notifications" className="space-y-4 mt-6">
          <Card className="p-6 bg-white border-gray-200">
            <div className="mb-6">
              <h3 className="text-gray-800 mb-1">Notification Preferences</h3>
              <p className="text-sm text-gray-600">Choose how you want to receive notifications</p>
            </div>

            <Separator className="mb-6" />

            <div className="space-y-6">
              {/* Notification Channels */}
              <div>
                <h4 className="text-gray-800 mb-4">Notification Channels</h4>
                <div className="space-y-4">
                  <div className="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div className="flex items-center gap-3">
                      <Mail className="w-5 h-5 text-blue-600" />
                      <div>
                        <p className="text-gray-800">Email Notifications</p>
                        <p className="text-sm text-gray-600">Receive notifications via email</p>
                      </div>
                    </div>
                    <Switch checked={emailNotifications} onCheckedChange={setEmailNotifications} />
                  </div>

                  <div className="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div className="flex items-center gap-3">
                      <Smartphone className="w-5 h-5 text-green-600" />
                      <div>
                        <p className="text-gray-800">SMS Notifications</p>
                        <p className="text-sm text-gray-600">Receive notifications via text message</p>
                      </div>
                    </div>
                    <Switch checked={smsNotifications} onCheckedChange={setSmsNotifications} />
                  </div>

                  <div className="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div className="flex items-center gap-3">
                      <Bell className="w-5 h-5 text-purple-600" />
                      <div>
                        <p className="text-gray-800">Push Notifications</p>
                        <p className="text-sm text-gray-600">Receive push notifications in browser</p>
                      </div>
                    </div>
                    <Switch checked={pushNotifications} onCheckedChange={setPushNotifications} />
                  </div>
                </div>
              </div>

              <Separator />

              {/* Notification Types */}
              <div>
                <h4 className="text-gray-800 mb-4">Notification Types</h4>
                <div className="space-y-3">
                  <div className="flex items-center justify-between py-3">
                    <div>
                      <p className="text-gray-800">New Booking Requests</p>
                      <p className="text-sm text-gray-600">When a tenant submits a booking request</p>
                    </div>
                    <Switch checked={newBooking} onCheckedChange={setNewBooking} />
                  </div>

                  <div className="flex items-center justify-between py-3">
                    <div>
                      <p className="text-gray-800">Payment Received</p>
                      <p className="text-sm text-gray-600">When a tenant makes a payment</p>
                    </div>
                    <Switch checked={paymentReceived} onCheckedChange={setPaymentReceived} />
                  </div>

                  <div className="flex items-center justify-between py-3">
                    <div>
                      <p className="text-gray-800">Maintenance Requests</p>
                      <p className="text-sm text-gray-600">When a tenant submits a maintenance request</p>
                    </div>
                    <Switch checked={maintenanceRequest} onCheckedChange={setMaintenanceRequest} />
                  </div>

                  <div className="flex items-center justify-between py-3">
                    <div>
                      <p className="text-gray-800">Tenant Messages</p>
                      <p className="text-sm text-gray-600">When you receive a new message</p>
                    </div>
                    <Switch checked={tenantMessage} onCheckedChange={setTenantMessage} />
                  </div>

                  <div className="flex items-center justify-between py-3">
                    <div>
                      <p className="text-gray-800">System Updates</p>
                      <p className="text-sm text-gray-600">Important system announcements and updates</p>
                    </div>
                    <Switch checked={systemUpdates} onCheckedChange={setSystemUpdates} />
                  </div>

                  <div className="flex items-center justify-between py-3">
                    <div>
                      <p className="text-gray-800">Marketing Emails</p>
                      <p className="text-sm text-gray-600">Tips, promotions, and feature updates</p>
                    </div>
                    <Switch checked={marketingEmails} onCheckedChange={setMarketingEmails} />
                  </div>
                </div>
              </div>
            </div>

            <div className="flex justify-end mt-6">
              <Button onClick={handleSaveNotificationSettings} className="gap-2">
                <Save className="w-4 h-4" />
                Save Notification Settings
              </Button>
            </div>
          </Card>
        </TabsContent>

        {/* Security Settings */}
        <TabsContent value="security" className="space-y-4 mt-6">
          <Card className="p-6 bg-white border-gray-200">
            <div className="mb-6">
              <h3 className="text-gray-800 mb-1">Security Settings</h3>
              <p className="text-sm text-gray-600">Manage your account security and privacy</p>
            </div>

            <Separator className="mb-6" />

            <div className="space-y-6">
              {/* Two-Factor Authentication */}
              <div className="p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <div className="flex items-start justify-between gap-4">
                  <div className="flex-1">
                    <div className="flex items-center gap-2 mb-2">
                      <Shield className="w-5 h-5 text-blue-600" />
                      <h4 className="text-gray-800">Two-Factor Authentication</h4>
                      {twoFactorAuth && <Badge className="bg-green-500">Enabled</Badge>}
                    </div>
                    <p className="text-sm text-gray-600 mb-3">
                      Add an extra layer of security to your account by requiring a verification code
                    </p>
                    {twoFactorAuth && (
                      <Button variant="outline" size="sm">Configure 2FA</Button>
                    )}
                  </div>
                  <Switch checked={twoFactorAuth} onCheckedChange={setTwoFactorAuth} />
                </div>
              </div>

              {/* Login Alerts */}
              <div className="flex items-center justify-between py-3">
                <div>
                  <p className="text-gray-800">Login Alerts</p>
                  <p className="text-sm text-gray-600">Get notified when someone logs into your account</p>
                </div>
                <Switch checked={loginAlerts} onCheckedChange={setLoginAlerts} />
              </div>

              <Separator />

              {/* Session Timeout */}
              <div className="space-y-2">
                <Label htmlFor="sessionTimeout">Session Timeout</Label>
                <Select value={sessionTimeout} onValueChange={setSessionTimeout}>
                  <SelectTrigger id="sessionTimeout">
                    <SelectValue />
                  </SelectTrigger>
                  <SelectContent>
                    <SelectItem value="15">15 minutes</SelectItem>
                    <SelectItem value="30">30 minutes</SelectItem>
                    <SelectItem value="60">1 hour</SelectItem>
                    <SelectItem value="120">2 hours</SelectItem>
                    <SelectItem value="never">Never</SelectItem>
                  </SelectContent>
                </Select>
                <p className="text-sm text-gray-600">Automatically log out after period of inactivity</p>
              </div>

              <Separator />

              {/* Active Sessions */}
              <div>
                <h4 className="text-gray-800 mb-4">Active Sessions</h4>
                <div className="space-y-3">
                  <div className="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div className="flex-1">
                      <p className="text-gray-800">Chrome on Windows</p>
                      <p className="text-sm text-gray-600">New York, USA • Active now</p>
                    </div>
                    <Badge className="bg-green-500">Current</Badge>
                  </div>
                  <div className="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div className="flex-1">
                      <p className="text-gray-800">Safari on iPhone</p>
                      <p className="text-sm text-gray-600">New York, USA • 2 hours ago</p>
                    </div>
                    <Button variant="outline" size="sm">Revoke</Button>
                  </div>
                </div>
              </div>
            </div>

            <div className="flex justify-end mt-6">
              <Button onClick={handleSaveSecuritySettings} className="gap-2">
                <Save className="w-4 h-4" />
                Save Security Settings
              </Button>
            </div>
          </Card>
        </TabsContent>

        {/* Payment Settings */}
        <TabsContent value="payment" className="space-y-4 mt-6">
          <Card className="p-6 bg-white border-gray-200">
            <div className="mb-6">
              <h3 className="text-gray-800 mb-1">Payment Settings</h3>
              <p className="text-sm text-gray-600">Configure payment methods and billing preferences</p>
            </div>

            <Separator className="mb-6" />

            <div className="space-y-6">
              {/* Payment Methods */}
              <div>
                <h4 className="text-gray-800 mb-4">Accepted Payment Methods</h4>
                <div className="space-y-3">
                  <div className="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div className="flex items-center gap-3">
                      <CreditCard className="w-5 h-5 text-blue-600" />
                      <div>
                        <p className="text-gray-800">Cash Payment</p>
                        <p className="text-sm text-gray-600">Accept cash payments from tenants</p>
                      </div>
                    </div>
                    <Switch 
                      checked={paymentMethods.cash} 
                      onCheckedChange={(checked) => setPaymentMethods({...paymentMethods, cash: checked})}
                    />
                  </div>

                  <div className="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div className="flex items-center gap-3">
                      <CreditCard className="w-5 h-5 text-green-600" />
                      <div>
                        <p className="text-gray-800">Bank Transfer</p>
                        <p className="text-sm text-gray-600">Accept payments via bank transfer</p>
                      </div>
                    </div>
                    <Switch 
                      checked={paymentMethods.bank} 
                      onCheckedChange={(checked) => setPaymentMethods({...paymentMethods, bank: checked})}
                    />
                  </div>

                  <div className="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div className="flex items-center gap-3">
                      <CreditCard className="w-5 h-5 text-purple-600" />
                      <div>
                        <p className="text-gray-800">Credit/Debit Card</p>
                        <p className="text-sm text-gray-600">Accept card payments online</p>
                      </div>
                    </div>
                    <Switch 
                      checked={paymentMethods.card} 
                      onCheckedChange={(checked) => setPaymentMethods({...paymentMethods, card: checked})}
                    />
                  </div>

                  <div className="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div className="flex items-center gap-3">
                      <CreditCard className="w-5 h-5 text-orange-600" />
                      <div>
                        <p className="text-gray-800">PayPal</p>
                        <p className="text-sm text-gray-600">Accept PayPal payments</p>
                      </div>
                    </div>
                    <Switch 
                      checked={paymentMethods.paypal} 
                      onCheckedChange={(checked) => setPaymentMethods({...paymentMethods, paypal: checked})}
                    />
                  </div>
                </div>
              </div>

              <Separator />

              {/* Auto Payment */}
              <div className="flex items-center justify-between py-3">
                <div>
                  <p className="text-gray-800">Automatic Payment Reminders</p>
                  <p className="text-sm text-gray-600">Send automatic reminders before payment due dates</p>
                </div>
                <Switch checked={autoPayment} onCheckedChange={setAutoPayment} />
              </div>

              <Separator />

              {/* Late Fee Settings */}
              <div>
                <h4 className="text-gray-800 mb-4">Late Fee Settings</h4>
                <div className="space-y-4">
                  <div className="flex items-center justify-between py-3">
                    <div>
                      <p className="text-gray-800">Enable Late Fees</p>
                      <p className="text-sm text-gray-600">Charge late fees for overdue payments</p>
                    </div>
                    <Switch checked={lateFeeEnabled} onCheckedChange={setLateFeeEnabled} />
                  </div>

                  {lateFeeEnabled && (
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-4 p-4 bg-gray-50 rounded-lg">
                      <div className="space-y-2">
                        <Label htmlFor="lateFeeAmount">Late Fee Amount ($)</Label>
                        <Input
                          id="lateFeeAmount"
                          type="number"
                          value={lateFeeAmount}
                          onChange={(e) => setLateFeeAmount(e.target.value)}
                          placeholder="Enter amount"
                        />
                      </div>

                      <div className="space-y-2">
                        <Label htmlFor="lateFeeGracePeriod">Grace Period (days)</Label>
                        <Input
                          id="lateFeeGracePeriod"
                          type="number"
                          value={lateFeeGracePeriod}
                          onChange={(e) => setLateFeeGracePeriod(e.target.value)}
                          placeholder="Enter days"
                        />
                      </div>
                    </div>
                  )}
                </div>
              </div>
            </div>

            <div className="flex justify-end mt-6">
              <Button onClick={handleSavePaymentSettings} className="gap-2">
                <Save className="w-4 h-4" />
                Save Payment Settings
              </Button>
            </div>
          </Card>
        </TabsContent>

        {/* Appearance Settings */}
        <TabsContent value="appearance" className="space-y-4 mt-6">
          <Card className="p-6 bg-white border-gray-200">
            <div className="mb-6">
              <h3 className="text-gray-800 mb-1">Appearance Settings</h3>
              <p className="text-sm text-gray-600">Customize the look and feel of your dashboard</p>
            </div>

            <Separator className="mb-6" />

            <div className="space-y-6">
              {/* Theme */}
              <div className="space-y-3">
                <Label>Theme</Label>
                <div className="grid grid-cols-3 gap-4">
                  <div 
                    onClick={() => setTheme('light')}
                    className={`p-4 rounded-lg border-2 cursor-pointer transition-all ${
                      theme === 'light' ? 'border-blue-500 bg-blue-50' : 'border-gray-200 hover:border-gray-300'
                    }`}
                  >
                    <div className="w-full h-20 bg-white rounded mb-2 border border-gray-200"></div>
                    <p className="text-center text-sm text-gray-800">Light</p>
                  </div>
                  <div 
                    onClick={() => setTheme('dark')}
                    className={`p-4 rounded-lg border-2 cursor-pointer transition-all ${
                      theme === 'dark' ? 'border-blue-500 bg-blue-50' : 'border-gray-200 hover:border-gray-300'
                    }`}
                  >
                    <div className="w-full h-20 bg-slate-800 rounded mb-2"></div>
                    <p className="text-center text-sm text-gray-800">Dark</p>
                  </div>
                  <div 
                    onClick={() => setTheme('auto')}
                    className={`p-4 rounded-lg border-2 cursor-pointer transition-all ${
                      theme === 'auto' ? 'border-blue-500 bg-blue-50' : 'border-gray-200 hover:border-gray-300'
                    }`}
                  >
                    <div className="w-full h-20 bg-gradient-to-r from-white to-slate-800 rounded mb-2"></div>
                    <p className="text-center text-sm text-gray-800">Auto</p>
                  </div>
                </div>
              </div>

              <Separator />

              {/* Language */}
              <div className="space-y-2">
                <Label htmlFor="language">Language</Label>
                <Select value={language} onValueChange={setLanguage}>
                  <SelectTrigger id="language">
                    <SelectValue />
                  </SelectTrigger>
                  <SelectContent>
                    <SelectItem value="en">English</SelectItem>
                    <SelectItem value="es">Español</SelectItem>
                    <SelectItem value="fr">Français</SelectItem>
                    <SelectItem value="de">Deutsch</SelectItem>
                  </SelectContent>
                </Select>
              </div>

              {/* Date Format */}
              <div className="space-y-2">
                <Label htmlFor="dateFormat">Date Format</Label>
                <Select value={dateFormat} onValueChange={setDateFormat}>
                  <SelectTrigger id="dateFormat">
                    <SelectValue />
                  </SelectTrigger>
                  <SelectContent>
                    <SelectItem value="MM/DD/YYYY">MM/DD/YYYY</SelectItem>
                    <SelectItem value="DD/MM/YYYY">DD/MM/YYYY</SelectItem>
                    <SelectItem value="YYYY-MM-DD">YYYY-MM-DD</SelectItem>
                  </SelectContent>
                </Select>
              </div>
            </div>

            <div className="flex justify-end mt-6">
              <Button onClick={handleSaveAppearanceSettings} className="gap-2">
                <Save className="w-4 h-4" />
                Save Appearance Settings
              </Button>
            </div>
          </Card>
        </TabsContent>
      </Tabs>
    </div>
  );
}
