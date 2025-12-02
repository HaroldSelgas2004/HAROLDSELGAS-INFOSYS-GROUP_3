import { useState } from 'react';
import { Home, Users, Grid3x3, Menu, Bell, LogOut, Settings, ChevronDown, DollarSign, TrendingUp, AlertTriangle, Plus, Search, Filter, Building2, Wrench, MessageSquare, Sparkles } from 'lucide-react';
import { Button } from './ui/button';
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuTrigger,
} from './ui/dropdown-menu';
import { Badge } from './ui/badge';
import { Input } from './ui/input';
import { RoomManagement } from './RoomManagement';
import { TenantList } from './TenantList';
import { FinancialOverview } from './FinancialOverview';
import { MaintenanceRequests } from './MaintenanceRequests';
import { AnnouncementManager } from './AnnouncementManager';
import { LandlordMessages } from './LandlordMessages';
import { AIAssistant } from './AIAssistant';
import { AIAutomation } from './AIAutomation';
import { LandlordSettings } from './LandlordSettings';

interface LandlordDashboardProps {
  onLogout: () => void;
  userName: string;
}

export function LandlordDashboard({ onLogout, userName }: LandlordDashboardProps) {
  const [activeMenu, setActiveMenu] = useState('dashboard');
  const [sidebarOpen, setSidebarOpen] = useState(true);
  const [showLogoutModal, setShowLogoutModal] = useState(false);
  const [showAIAssistant, setShowAIAssistant] = useState(false);

  const dashboardStats = [
    { 
      id: 1, 
      title: 'Total Rooms', 
      value: '26', 
      change: '+2 this month',
      trend: 'up',
      color: 'bg-gradient-to-br from-blue-500 to-blue-600', 
      icon: Home 
    },
    { 
      id: 2, 
      title: 'Occupied', 
      value: '22', 
      change: '84.6% occupancy',
      trend: 'up',
      color: 'bg-gradient-to-br from-green-500 to-green-600', 
      icon: Users 
    },
    { 
      id: 3, 
      title: 'Vacant', 
      value: '4', 
      change: '15.4% available',
      trend: 'down',
      color: 'bg-gradient-to-br from-orange-500 to-orange-600', 
      icon: Grid3x3 
    },
    { 
      id: 4, 
      title: 'Monthly Revenue', 
      value: '$9,900', 
      change: '+12% from last month',
      trend: 'up',
      color: 'bg-gradient-to-br from-purple-500 to-purple-600', 
      icon: DollarSign 
    },
  ];

  const renderContent = () => {
    switch (activeMenu) {
      case 'rooms':
        return <RoomManagement />;
      case 'tenants':
        return <TenantList />;
      case 'reports':
        return <FinancialOverview />;
      case 'maintenance':
        return <MaintenanceRequests />;
      case 'announcements':
        return <AnnouncementManager />;
      case 'messages':
        return <LandlordMessages />;
      case 'ai-automation':
        return <AIAutomation />;
      case 'settings':
        return <LandlordSettings />;
      default:
        return (
          <div>
            <div className="flex items-center justify-between mb-6">
              <div>
                <h2 className="text-gray-800 mb-1">Dashboard Overview</h2>
                <p className="text-gray-600 text-sm">Welcome back! Here's what's happening today.</p>
              </div>
              <Button className="gap-2">
                <Plus className="w-4 h-4" />
                Quick Action
              </Button>
            </div>

            {/* Dashboard Stats */}
            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
              {dashboardStats.map((stat) => {
                const IconComponent = stat.icon;
                return (
                  <div
                    key={stat.id}
                    className={`${stat.color} rounded-xl p-6 text-white shadow-lg hover:shadow-xl transition-shadow cursor-pointer`}
                  >
                    <div className="flex items-center justify-between mb-4">
                      <p className="text-sm opacity-90">{stat.title}</p>
                      <IconComponent className="w-8 h-8 opacity-90" />
                    </div>
                    <p className="text-3xl mb-2">{stat.value}</p>
                    <div className="flex items-center gap-1 text-sm opacity-90">
                      {stat.trend === 'up' ? (
                        <TrendingUp className="w-4 h-4" />
                      ) : (
                        <AlertTriangle className="w-4 h-4" />
                      )}
                      <span>{stat.change}</span>
                    </div>
                  </div>
                );
              })}
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
              <div className="lg:col-span-2">
                <RoomManagement preview />
              </div>
              <div>
                <MaintenanceRequests preview />
              </div>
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
          <p className="text-sm text-slate-400 mt-1">Landlord Portal</p>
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
            onClick={() => setActiveMenu('rooms')}
            className={`w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700/50 transition-all mb-1 ${
              activeMenu === 'rooms' ? 'bg-blue-600 shadow-lg' : ''
            }`}
          >
            <Building2 className="w-5 h-5" />
            <span>Room Management</span>
          </button>

          <button
            onClick={() => setActiveMenu('tenants')}
            className={`w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700/50 transition-all mb-1 ${
              activeMenu === 'tenants' ? 'bg-blue-600 shadow-lg' : ''
            }`}
          >
            <Users className="w-5 h-5" />
            <span>Tenant Management</span>
          </button>

          <button
            onClick={() => setActiveMenu('reports')}
            className={`w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700/50 transition-all mb-1 ${
              activeMenu === 'reports' ? 'bg-blue-600 shadow-lg' : ''
            }`}
          >
            <DollarSign className="w-5 h-5" />
            <span>Financial Reports</span>
          </button>

          <button
            onClick={() => setActiveMenu('maintenance')}
            className={`w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700/50 transition-all mb-1 ${
              activeMenu === 'maintenance' ? 'bg-blue-600 shadow-lg' : ''
            }`}
          >
            <Wrench className="w-5 h-5" />
            <span>Maintenance</span>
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
            onClick={() => setActiveMenu('messages')}
            className={`w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700/50 transition-all mb-1 ${
              activeMenu === 'messages' ? 'bg-blue-600 shadow-lg' : ''
            }`}
          >
            <MessageSquare className="w-5 h-5" />
            <span>Messages</span>
            <Badge className="ml-auto bg-blue-500">5</Badge>
          </button>

          <button
            onClick={() => setActiveMenu('ai-automation')}
            className={`w-full flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-slate-700/50 transition-all mb-1 bg-gradient-to-r from-purple-600/20 to-blue-600/20 border border-purple-500/30 ${
              activeMenu === 'ai-automation' ? 'bg-blue-600 shadow-lg' : ''
            }`}
          >
            <Sparkles className="w-5 h-5 text-purple-400" />
            <span className="text-purple-100">AI Automation</span>
            <Badge className="ml-auto bg-purple-500">NEW</Badge>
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
          <div className="flex items-center gap-4">
            <button onClick={() => setSidebarOpen(!sidebarOpen)} className="hover:bg-gray-100 p-2 rounded-lg transition-colors">
              <Menu className="w-6 h-6 text-gray-600" />
            </button>

            <div className="relative hidden md:block">
              <Search className="w-5 h-5 text-gray-400 absolute left-3 top-1/2 transform -translate-y-1/2" />
              <Input 
                placeholder="Search rooms, tenants..." 
                className="pl-10 w-80"
              />
            </div>
          </div>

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
                5
              </Badge>
            </div>

            <div className="relative cursor-pointer hover:bg-gray-100 p-2 rounded-lg transition-colors">
              <Bell className="w-5 h-5 text-gray-600" />
              <Badge className="absolute -top-1 -right-1 bg-red-500 text-white h-5 w-5 flex items-center justify-center p-0 text-xs">
                3
              </Badge>
            </div>

            <div className="flex items-center gap-2">
              <div className="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white">
                {userName.charAt(0).toUpperCase()}
              </div>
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
      </div>

      {/* AI Assistant Modal */}
      {showAIAssistant && (
        <AIAssistant
          onClose={() => setShowAIAssistant(false)}
          userType="landlord"
        />
      )}
    </div>
  );
}