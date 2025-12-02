import { useState } from 'react';
import { User, Bell, Lock, CreditCard, Globe, Shield, Mail, Smartphone, Palette, Save, Upload, Eye, EyeOff, Home } from 'lucide-react';
import { Button } from './ui/button';
import { Input } from './ui/input';
import { Label } from './ui/label';
import { Switch } from './ui/switch';
import { Card } from './ui/card';
import { Tabs, TabsContent, TabsList, TabsTrigger } from './ui/tabs';
import { Separator } from './ui/separator';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from './ui/select';
import { Avatar, AvatarFallback } from './ui/avatar';
import { Badge } from './ui/badge';
import { toast } from 'sonner@2.0.3';

export function TenantSettings() {
  const [showPassword, setShowPassword] = useState(false);
  const [showNewPassword, setShowNewPassword] = useState(false);
  
  // Profile Settings State
  const [fullName, setFullName] = useState('John Doe');
  const [email, setEmail] = useState('john.tenant@email.com');
  const [phone, setPhone] = useState('+1 (555) 234-5678');
  const [emergencyContact, setEmergencyContact] = useState('Jane Doe');
  const [emergencyPhone, setEmergencyPhone] = useState('+1 (555) 345-6789');
  const [occupation, setOccupation] = useState('Software Engineer');
  const [currentPassword, setCurrentPassword] = useState('');
  const [newPassword, setNewPassword] = useState('');
  const [confirmPassword, setConfirmPassword] = useState('');

  // Room Info State (read-only)
  const roomInfo = {
    number: '101',
    type: 'Solo Room',
    floor: '1st Floor',
    monthlyRent: '$450',
    moveInDate: 'Jan 1, 2024',
    leaseEndDate: 'Dec 31, 2024'
  };

  // Notification Settings State
  const [emailNotifications, setEmailNotifications] = useState(true);
  const [smsNotifications, setSmsNotifications] = useState(false);
  const [pushNotifications, setPushNotifications] = useState(true);
  const [paymentReminders, setPaymentReminders] = useState(true);
  const [maintenanceUpdates, setMaintenanceUpdates] = useState(true);
  const [announcements, setAnnouncements] = useState(true);
  const [messageNotifications, setMessageNotifications] = useState(true);
  const [systemUpdates, setSystemUpdates] = useState(false);

  // Security Settings State
  const [twoFactorAuth, setTwoFactorAuth] = useState(false);
  const [loginAlerts, setLoginAlerts] = useState(true);
  const [sessionTimeout, setSessionTimeout] = useState('30');

  // Payment Settings State
  const [autoPayEnabled, setAutoPayEnabled] = useState(false);
  const [paymentMethod, setPaymentMethod] = useState('bank');
  const [savedCards, setSavedCards] = useState([
    { id: 1, type: 'Visa', last4: '4242', expiry: '12/25', isDefault: true },
    { id: 2, type: 'Mastercard', last4: '8888', expiry: '09/26', isDefault: false }
  ]);

  // Appearance Settings State
  const [theme, setTheme] = useState('dark');
  const [language, setLanguage] = useState('en');
  const [dateFormat, setDateFormat] = useState('MM/DD/YYYY');

  const handleSaveProfileSettings = () => {
    if (newPassword && newPassword !== confirmPassword) {
      toast.error('New passwords do not match!');
      return;
    }
    // Save profile settings logic
    toast.success('Profile updated successfully!');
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

  const handleSetDefaultCard = (cardId: number) => {
    setSavedCards(savedCards.map(card => ({
      ...card,
      isDefault: card.id === cardId
    })));
    toast.success('Default payment method updated!');
  };

  const handleRemoveCard = (cardId: number) => {
    setSavedCards(savedCards.filter(card => card.id !== cardId));
    toast.success('Payment method removed!');
  };

  return (
    <div className="space-y-6">
      <div>
        <h2 className="text-gray-800 mb-1">Settings</h2>
        <p className="text-gray-600 text-sm">Manage your account and preferences</p>
      </div>

      <Tabs defaultValue="profile" className="w-full">
        <TabsList className="grid w-full grid-cols-3 lg:grid-cols-5 bg-white border border-gray-200">
          <TabsTrigger value="profile" className="gap-2">
            <User className="w-4 h-4" />
            <span className="hidden sm:inline">Profile</span>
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
            <CreditCard className="w-4 h-4" />
            <span className="hidden sm:inline">Payment</span>
          </TabsTrigger>
          <TabsTrigger value="appearance" className="gap-2">
            <Palette className="w-4 h-4" />
            <span className="hidden sm:inline">Appearance</span>
          </TabsTrigger>
        </TabsList>

        {/* Profile Settings */}
        <TabsContent value="profile" className="space-y-4 mt-6">
          {/* Room Information Card */}
          <Card className="p-6 bg-gradient-to-br from-blue-500 to-blue-600 text-white border-0">
            <div className="flex items-center gap-4 mb-4">
              <div className="w-16 h-16 rounded-lg bg-white/20 backdrop-blur flex items-center justify-center">
                <Home className="w-8 h-8" />
              </div>
              <div>
                <h3 className="mb-1">Your Room</h3>
                <p className="text-sm opacity-90">Room {roomInfo.number} - {roomInfo.type}</p>
              </div>
            </div>
            <div className="grid grid-cols-2 md:grid-cols-3 gap-4">
              <div>
                <p className="text-sm opacity-75">Floor</p>
                <p>{roomInfo.floor}</p>
              </div>
              <div>
                <p className="text-sm opacity-75">Monthly Rent</p>
                <p>{roomInfo.monthlyRent}</p>
              </div>
              <div>
                <p className="text-sm opacity-75">Move-in Date</p>
                <p>{roomInfo.moveInDate}</p>
              </div>
              <div>
                <p className="text-sm opacity-75">Lease End</p>
                <p>{roomInfo.leaseEndDate}</p>
              </div>
            </div>
          </Card>

          {/* Personal Information */}
          <Card className="p-6 bg-white border-gray-200">
            <div className="flex items-center gap-4 mb-6">
              <Avatar className="w-20 h-20">
                <AvatarFallback className="bg-gradient-to-br from-purple-500 to-purple-600 text-white text-2xl">
                  JD
                </AvatarFallback>
              </Avatar>
              <div className="flex-1">
                <h3 className="text-gray-800 mb-1">Personal Information</h3>
                <p className="text-sm text-gray-600">Manage your personal details</p>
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
                  <Label htmlFor="occupation">Occupation</Label>
                  <Input
                    id="occupation"
                    value={occupation}
                    onChange={(e) => setOccupation(e.target.value)}
                    placeholder="Enter your occupation"
                  />
                </div>

                <div className="space-y-2">
                  <Label htmlFor="email">Email Address</Label>
                  <Input
                    id="email"
                    type="email"
                    value={email}
                    onChange={(e) => setEmail(e.target.value)}
                    placeholder="Enter email address"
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
              </div>

              <Separator />

              {/* Emergency Contact */}
              <div>
                <h4 className="text-gray-800 mb-4">Emergency Contact</h4>
                <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                  <div className="space-y-2">
                    <Label htmlFor="emergencyContact">Contact Name</Label>
                    <Input
                      id="emergencyContact"
                      value={emergencyContact}
                      onChange={(e) => setEmergencyContact(e.target.value)}
                      placeholder="Enter emergency contact name"
                    />
                  </div>

                  <div className="space-y-2">
                    <Label htmlFor="emergencyPhone">Contact Phone</Label>
                    <Input
                      id="emergencyPhone"
                      value={emergencyPhone}
                      onChange={(e) => setEmergencyPhone(e.target.value)}
                      placeholder="Enter emergency contact phone"
                    />
                  </div>
                </div>
              </div>

              <Separator />

              {/* Change Password */}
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
              <Button onClick={handleSaveProfileSettings} className="gap-2">
                <Save className="w-4 h-4" />
                Save Profile Settings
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
                      <p className="text-gray-800">Payment Reminders</p>
                      <p className="text-sm text-gray-600">Get reminded about upcoming rent payments</p>
                    </div>
                    <Switch checked={paymentReminders} onCheckedChange={setPaymentReminders} />
                  </div>

                  <div className="flex items-center justify-between py-3">
                    <div>
                      <p className="text-gray-800">Maintenance Updates</p>
                      <p className="text-sm text-gray-600">Updates on your maintenance requests</p>
                    </div>
                    <Switch checked={maintenanceUpdates} onCheckedChange={setMaintenanceUpdates} />
                  </div>

                  <div className="flex items-center justify-between py-3">
                    <div>
                      <p className="text-gray-800">Announcements</p>
                      <p className="text-sm text-gray-600">Important announcements from management</p>
                    </div>
                    <Switch checked={announcements} onCheckedChange={setAnnouncements} />
                  </div>

                  <div className="flex items-center justify-between py-3">
                    <div>
                      <p className="text-gray-800">Message Notifications</p>
                      <p className="text-sm text-gray-600">When you receive a new message</p>
                    </div>
                    <Switch checked={messageNotifications} onCheckedChange={setMessageNotifications} />
                  </div>

                  <div className="flex items-center justify-between py-3">
                    <div>
                      <p className="text-gray-800">System Updates</p>
                      <p className="text-sm text-gray-600">Important system announcements</p>
                    </div>
                    <Switch checked={systemUpdates} onCheckedChange={setSystemUpdates} />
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
                      <p className="text-sm text-gray-600">New York, USA • 1 hour ago</p>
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
              <p className="text-sm text-gray-600">Manage your payment methods and preferences</p>
            </div>

            <Separator className="mb-6" />

            <div className="space-y-6">
              {/* Auto-Pay */}
              <div className="p-4 bg-green-50 border border-green-200 rounded-lg">
                <div className="flex items-start justify-between gap-4">
                  <div className="flex-1">
                    <div className="flex items-center gap-2 mb-2">
                      <CreditCard className="w-5 h-5 text-green-600" />
                      <h4 className="text-gray-800">Auto-Pay</h4>
                      {autoPayEnabled && <Badge className="bg-green-500">Active</Badge>}
                    </div>
                    <p className="text-sm text-gray-600 mb-3">
                      Automatically pay your rent on the due date each month
                    </p>
                    {autoPayEnabled && (
                      <p className="text-sm text-gray-600">
                        Next payment: <span className="text-gray-800">Dec 1, 2024 - $450.00</span>
                      </p>
                    )}
                  </div>
                  <Switch checked={autoPayEnabled} onCheckedChange={setAutoPayEnabled} />
                </div>
              </div>

              <Separator />

              {/* Preferred Payment Method */}
              <div className="space-y-2">
                <Label htmlFor="paymentMethod">Preferred Payment Method</Label>
                <Select value={paymentMethod} onValueChange={setPaymentMethod}>
                  <SelectTrigger id="paymentMethod">
                    <SelectValue />
                  </SelectTrigger>
                  <SelectContent>
                    <SelectItem value="cash">Cash</SelectItem>
                    <SelectItem value="bank">Bank Transfer</SelectItem>
                    <SelectItem value="card">Credit/Debit Card</SelectItem>
                    <SelectItem value="paypal">PayPal</SelectItem>
                  </SelectContent>
                </Select>
              </div>

              <Separator />

              {/* Saved Payment Methods */}
              <div>
                <div className="flex items-center justify-between mb-4">
                  <h4 className="text-gray-800">Saved Payment Methods</h4>
                  <Button variant="outline" size="sm" className="gap-2">
                    <CreditCard className="w-4 h-4" />
                    Add New Card
                  </Button>
                </div>
                <div className="space-y-3">
                  {savedCards.map(card => (
                    <div key={card.id} className="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                      <div className="flex items-center gap-3">
                        <div className="w-12 h-8 rounded bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
                          <CreditCard className="w-5 h-5 text-white" />
                        </div>
                        <div>
                          <div className="flex items-center gap-2">
                            <p className="text-gray-800">{card.type} •••• {card.last4}</p>
                            {card.isDefault && <Badge variant="outline" className="text-xs">Default</Badge>}
                          </div>
                          <p className="text-sm text-gray-600">Expires {card.expiry}</p>
                        </div>
                      </div>
                      <div className="flex items-center gap-2">
                        {!card.isDefault && (
                          <Button 
                            variant="outline" 
                            size="sm"
                            onClick={() => handleSetDefaultCard(card.id)}
                          >
                            Set Default
                          </Button>
                        )}
                        <Button 
                          variant="outline" 
                          size="sm"
                          onClick={() => handleRemoveCard(card.id)}
                        >
                          Remove
                        </Button>
                      </div>
                    </div>
                  ))}
                </div>
              </div>

              <Separator />

              {/* Payment History */}
              <div>
                <h4 className="text-gray-800 mb-4">Recent Payments</h4>
                <div className="space-y-3">
                  <div className="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                      <p className="text-gray-800">November Rent</p>
                      <p className="text-sm text-gray-600">Paid on Nov 1, 2024</p>
                    </div>
                    <div className="text-right">
                      <p className="text-gray-800">$450.00</p>
                      <Badge className="bg-green-500 text-xs">Paid</Badge>
                    </div>
                  </div>
                  <div className="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                      <p className="text-gray-800">October Rent</p>
                      <p className="text-sm text-gray-600">Paid on Oct 1, 2024</p>
                    </div>
                    <div className="text-right">
                      <p className="text-gray-800">$450.00</p>
                      <Badge className="bg-green-500 text-xs">Paid</Badge>
                    </div>
                  </div>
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
