import { useState } from 'react';
import { Home, Receipt, User, MessageSquare, FileText, Menu, Bell, LogOut, Settings, ChevronDown, CreditCard, Calendar, AlertCircle, Download, Sparkles } from 'lucide-react';
import { Button } from './ui/button';
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuTrigger,
} from './ui/dropdown-menu';
import { Badge } from './ui/badge';
import { Avatar, AvatarFallback } from './ui/avatar';
import { TenantPayments } from './TenantPayments';
import { TenantMaintenance } from './TenantMaintenance';
import { TenantMessages } from './TenantMessages';
import { TenantProfile } from './TenantProfile';
import { TenantAnnouncements } from './TenantAnnouncements';
import { AIAssistant } from './AIAssistant';
import { TenantSettings } from './TenantSettings';

interface TenantDashboardProps {
  onLogout: () => void;
  userName: string;
}

export function TenantDashboard({ onLogout, userName }: TenantDashboardProps) {
  const [activeMenu, setActiveMenu] = useState('dashboard');
  const [sidebarOpen, setSidebarOpen] = useState(true);
  const [showLogoutModal, setShowLogoutModal] = useState(false);
  const [showAIAssistant, setShowAIAssistant] = useState(false);

  const quickStats = [
    { id: 1, title: 'Monthly Rent', value: '$450', color: 'bg-gradient-to-br from-blue-500 to-blue-600', icon: CreditCard },
    { id: 2, title: 'Next Due Date', value: 'Dec 1', color: 'bg-gradient-to-br from-green-500 to-green-600', icon: Calendar },
    { id: 3, title: 'Room Number', value: '101', color: 'bg-gradient-to-br from-purple-500 to-purple-600', icon: Home },
    { id: 4, title: 'Open Requests', value: '2', color: 'bg-gradient-to-br from-orange-500 to-orange-600', icon: AlertCircle },
  ];

  const renderContent = () => {
    switch (activeMenu) {
      case 'payments':
        return <TenantPayments />;
      case 'maintenance':
        return <TenantMaintenance />;
      case 'messages':
        return <TenantMessages />;
      case 'profile':
        return <TenantProfile />;
      case 'announcements':
        return <TenantAnnouncements />;
      case 'settings':
        return <TenantSettings />;
      default:
        return (
          <div>
            <div className="mb-6">
              <h2 className="text-gray-800 mb-1">Welcome back, John!</h2>
              <p className="text-gray-600 text-sm">Here's your boarding house overview</p>
            </div>

            {/* Quick Stats */}
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
              {quickStats.map((stat) => {
                const IconComponent = stat.icon;
                return (
                  <div
                    key={stat.id}
                    className={`${stat.color} rounded-xl p-6 text-white shadow-lg hover:shadow-xl transition-shadow`}
                  >
                    <div className="flex items-center justify-between mb-2">
                      <p className="text-sm opacity-90">{stat.title}</p>
                      <IconComponent className="w-6 h-6" />
                    </div>
                    <p className="text-3xl">{stat.value}</p>
                  </div>
                );
              })}
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
              <div className="lg:col-span-2">
                <TenantPayments preview />
              </div>
              <div>
                <TenantAnnouncements preview />
              </div>
            </div>

            <div className="mt-6">
              <TenantMaintenance preview />
            </div>
          </div>
        );
    }
  };

  return (
    <div className="flex h-screen bg-gray-50">
      {/* Sidebar */}
      <aside className={`${sidebarOpen ? 'w-64' : 'w-0'} bg-gradient-to-b from-slate-800 to-slate-900 text-white transition-all duration-300 overflow-hidden shadow-2xl flex flex-col`}>
        <div className="p-6 border-b border-slate-700">
          <h1 className="text-2xl">BoardingHub</h1>
          <p className="text-sm text-slate-400 mt-1">Tenant Portal</p>
        </div>

        <nav className="mt-6 px-3 flex-1 overflow-y-auto">
          <button
            onClick={() => setActiveMenu('dashboard')}
            className={`w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700/50 transition-all mb-1 ${
              activeMenu === 'dashboard' ? 'bg-blue-600 shadow-lg' : ''
            }`}
          >
            <Home className="w-5 h-5" />
            <span>Dashboard</span>
          </button>

          <button
            onClick={() => setActiveMenu('payments')}
            className={`w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700/50 transition-all mb-1 ${
              activeMenu === 'payments' ? 'bg-blue-600 shadow-lg' : ''
            }`}
          >
            <Receipt className="w-5 h-5" />
            <span>Payments</span>
          </button>

          <button
            onClick={() => setActiveMenu('maintenance')}
            className={`w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700/50 transition-all mb-1 ${
              activeMenu === 'maintenance' ? 'bg-blue-600 shadow-lg' : ''
            }`}
          >
            <FileText className="w-5 h-5" />
            <span>Maintenance</span>
            <Badge className="ml-auto bg-orange-500">2</Badge>
          </button>

          <button
            onClick={() => setActiveMenu('messages')}
            className={`w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700/50 transition-all mb-1 ${
              activeMenu === 'messages' ? 'bg-blue-600 shadow-lg' : ''
            }`}
          >
            <MessageSquare className="w-5 h-5" />
            <span>Messages</span>
            <Badge className="ml-auto bg-red-500">3</Badge>
          </button>

          <button
            onClick={() => setActiveMenu('announcements')}
            className={`w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700/50 transition-all mb-1 ${
              activeMenu === 'announcements' ? 'bg-blue-600 shadow-lg' : ''
            }`}
          >
            <Bell className="w-5 h-5" />
            <span>Announcements</span>
          </button>

          <button
            onClick={() => setActiveMenu('profile')}
            className={`w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700/50 transition-all mb-1 ${
              activeMenu === 'profile' ? 'bg-blue-600 shadow-lg' : ''
            }`}
          >
            <User className="w-5 h-5" />
            <span>My Profile</span>
          </button>
        </nav>

        {/* Bottom Navigation - Settings & Logout */}
        <div className="p-3">
          <button
            onClick={() => setActiveMenu('settings')}
            className={`w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700/50 transition-all mb-2 ${
              activeMenu === 'settings' ? 'bg-blue-600 shadow-lg' : ''
            }`}
          >
            <Settings className="w-5 h-5" />
            <span>Settings</span>
          </button>

          <button
            onClick={() => onLogout()}
            className="w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-red-600/20 transition-all text-red-400 hover:text-red-300"
          >
            <LogOut className="w-5 h-5" />
            <span>Logout</span>
          </button>
        </div>
      </aside>

      {/* Main Content */}
      <div className="flex-1 flex flex-col overflow-hidden">
        {/* Top Bar */}
        <header className="bg-white shadow-sm p-4 flex items-center justify-between border-b border-gray-200">
          <button onClick={() => setSidebarOpen(!sidebarOpen)} className="hover:bg-gray-100 p-2 rounded-lg transition-colors">
            <Menu className="w-6 h-6 text-gray-600" />
          </button>

          <div className="flex items-center gap-4">
            <Button
              onClick={() => setShowAIAssistant(true)}
              className="gap-2 bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700"
            >
              <Sparkles className="w-4 h-4" />
              AI Assistant
            </Button>

            <div className="relative cursor-pointer hover:bg-gray-100 p-2 rounded-lg transition-colors" onClick={() => setActiveMenu('messages')}>
              <MessageSquare className="w-5 h-5 text-gray-600" />
              <Badge className="absolute -top-1 -right-1 bg-blue-500 text-white h-5 w-5 flex items-center justify-center p-0 text-xs">
                3
              </Badge>
            </div>

            <div className="relative cursor-pointer hover:bg-gray-100 p-2 rounded-lg transition-colors">
              <Bell className="w-5 h-5 text-gray-600" />
              <Badge className="absolute -top-1 -right-1 bg-red-500 text-white h-5 w-5 flex items-center justify-center p-0 text-xs">
                2
              </Badge>
            </div>

            <div className="flex items-center gap-2">
              <Avatar className="w-8 h-8">
                <AvatarFallback className="bg-blue-600 text-white">{userName.charAt(0).toUpperCase()}</AvatarFallback>
              </Avatar>
              <span>{userName}</span>
            </div>
          </div>
        </header>

        {/* Dashboard Content */}
        <main className="flex-1 p-6 overflow-auto">
          <div className="max-w-7xl mx-auto">
            {renderContent()}
          </div>
        </main>

        {/* Footer */}
        <footer className="bg-white border-t p-4 text-center text-gray-600 text-sm">
          <p>© 2025 BoardingHub - Tenant Portal. All rights reserved</p>
        </footer>
      </div>

      {/* AI Assistant Modal */}
      {showAIAssistant && (
        <AIAssistant
          onClose={() => setShowAIAssistant(false)}
          userType="tenant"
        />
      )}
    </div>
  );
}