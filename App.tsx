import { useState } from 'react';
import { LandlordDashboard } from './components/LandlordDashboard';
import { TenantDashboard } from './components/TenantDashboard';
import { Login } from './components/Login';
import { Register } from './components/Register';
import { ForgotPassword } from './components/ForgotPassword';

export default function App() {
  const [isLoggedIn, setIsLoggedIn] = useState(false);
  const [showRegister, setShowRegister] = useState(false);
  const [showForgotPassword, setShowForgotPassword] = useState(false);
  const [view, setView] = useState<'landlord' | 'tenant'>('landlord');
  const [userName, setUserName] = useState('');

  const handleLogin = (role: 'tenant' | 'landlord', email: string) => {
    setView(role);
    setIsLoggedIn(true);
    setShowRegister(false);
    setShowForgotPassword(false);
    // Extract name from email if not set
    if (!userName) {
      const name = email.split('@')[0];
      setUserName(name.charAt(0).toUpperCase() + name.slice(1));
    }
  };

  const handleLogout = () => {
    setIsLoggedIn(false);
    setShowRegister(false);
    setShowForgotPassword(false);
    setUserName('');
  };

  const handleRegister = (name: string, role: 'tenant' | 'landlord') => {
    setUserName(name);
    setView(role);
    setShowRegister(false);
    setIsLoggedIn(true);
  };

  if (!isLoggedIn) {
    if (showForgotPassword) {
      return (
        <ForgotPassword
          onBackToLogin={() => setShowForgotPassword(false)}
        />
      );
    }
    
    if (showRegister) {
      return (
        <Register
          onBackToLogin={() => setShowRegister(false)}
          onRegister={handleRegister}
        />
      );
    }
    
    return (
      <Login
        onLogin={handleLogin}
        onShowRegister={() => setShowRegister(true)}
        onShowForgotPassword={() => setShowForgotPassword(true)}
      />
    );
  }

  return (
    <div className="min-h-screen bg-gray-100">
      {/* Render Selected View */}
      {view === 'landlord' ? <LandlordDashboard onLogout={handleLogout} userName={userName} /> : <TenantDashboard onLogout={handleLogout} userName={userName} />}
    </div>
  );
}