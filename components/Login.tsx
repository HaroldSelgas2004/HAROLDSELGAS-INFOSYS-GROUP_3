import { useState } from 'react';
import { Button } from './ui/button';
import { Input } from './ui/input';
import { Checkbox } from './ui/checkbox';
import { User, Building, Mail, Lock, MapPin, Home, Briefcase, Key, HelpCircle } from 'lucide-react';

interface LoginProps {
  onLogin: (role: 'tenant' | 'landlord', email: string) => void;
  onShowRegister: () => void;
  onShowForgotPassword: () => void;
}

export function Login({ onLogin, onShowRegister, onShowForgotPassword }: LoginProps) {
  const [selectedRole, setSelectedRole] = useState<'tenant' | 'landlord'>('tenant');
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [rememberMe, setRememberMe] = useState(false);
  const [showPassword, setShowPassword] = useState(false);
  const [errors, setErrors] = useState<{ email?: string; password?: string }>({});

  const validateForm = () => {
    const newErrors: { email?: string; password?: string } = {};

    if (!email) {
      newErrors.email = 'Email is required';
    } else if (!/\S+@\S+\.\S+/.test(email)) {
      newErrors.email = 'Email is invalid';
    }

    if (!password) {
      newErrors.password = 'Password is required';
    } else if (password.length < 6) {
      newErrors.password = 'Password must be at least 6 characters';
    }

    setErrors(newErrors);
    return Object.keys(newErrors).length === 0;
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    
    if (validateForm()) {
      // Auto-detect role based on email
      const emailLower = email.toLowerCase();
      let role: 'tenant' | 'landlord' = 'tenant';
      
      if (emailLower.includes('landlord')) {
        role = 'landlord';
      } else if (emailLower.includes('tenant')) {
        role = 'tenant';
      } else {
        // If neither keyword found, use selected role
        role = selectedRole;
      }
      
      console.log('Login:', { email, password, role, rememberMe });
      onLogin(role, email);
    }
  };

  return (
    <div className="min-h-screen relative overflow-hidden bg-gradient-to-br from-emerald-500 via-teal-500 to-yellow-400 flex items-center justify-center p-4">
      {/* Decorative Background Icons */}
      <div className="absolute top-20 left-20 w-16 h-16 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center animate-float">
        <MapPin className="w-8 h-8 text-white/70" />
      </div>
      
      <div className="absolute top-24 right-20 w-20 h-20 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center animate-float-delay-1">
        <Home className="w-10 h-10 text-white/70" />
      </div>
      
      <div className="absolute bottom-40 left-32 w-16 h-16 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center animate-float-delay-2">
        <Briefcase className="w-8 h-8 text-white/70" />
      </div>
      
      <div className="absolute bottom-1/3 right-32 w-20 h-20 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center animate-float-delay-3">
        <Key className="w-10 h-10 text-white/70" />
      </div>

      {/* Help Button */}
      <button className="absolute bottom-8 right-8 w-12 h-12 bg-gray-900 hover:bg-gray-800 text-white rounded-full flex items-center justify-center shadow-lg transition-all hover:scale-110">
        <HelpCircle className="w-6 h-6" />
      </button>

      {/* Login Card */}
      <div className="w-full max-w-md">
        {/* Header */}
        <div className="text-center mb-8">
          <h1 className="text-4xl text-white mb-2">
            BoardingHouse<span className="font-light">Finder</span>
          </h1>
          <p className="text-white/90 text-sm">Find Your Perfect Home Away From Home</p>
        </div>

        {/* Login Form Card */}
        <div className="bg-white rounded-3xl shadow-2xl p-8">
          <p className="text-center text-gray-600 mb-6">Sign in to start your session</p>

          <form onSubmit={handleSubmit} className="space-y-6">
            {/* Role Selection */}
            <div className="grid grid-cols-2 gap-4">
              <button
                type="button"
                onClick={() => setSelectedRole('tenant')}
                className={`flex flex-col items-center justify-center p-4 rounded-xl border-2 transition-all ${
                  selectedRole === 'tenant'
                    ? 'border-teal-500 bg-teal-50 text-teal-600'
                    : 'border-gray-200 bg-white text-gray-600 hover:border-gray-300'
                }`}
              >
                <User className="w-6 h-6 mb-2" />
                <span className="text-sm">Tenants</span>
              </button>

              <button
                type="button"
                onClick={() => setSelectedRole('landlord')}
                className={`flex flex-col items-center justify-center p-4 rounded-xl border-2 transition-all ${
                  selectedRole === 'landlord'
                    ? 'border-teal-500 bg-teal-50 text-teal-600'
                    : 'border-gray-200 bg-white text-gray-600 hover:border-gray-300'
                }`}
              >
                <Building className="w-6 h-6 mb-2" />
                <span className="text-sm">Landlord</span>
              </button>
            </div>

            {/* Email Input */}
            <div className="space-y-2">
              <div className="relative">
                <Mail className="absolute left-4 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" />
                <Input
                  type="email"
                  placeholder="Admin22@gmail.com"
                  value={email}
                  onChange={(e) => {
                    setEmail(e.target.value);
                    if (errors.email) setErrors({ ...errors, email: undefined });
                  }}
                  className={`pl-12 pr-4 py-6 rounded-xl border-2 ${
                    errors.email ? 'border-red-300' : 'border-gray-200'
                  } focus:border-teal-500`}
                />
              </div>
              {errors.email && (
                <p className="text-red-500 text-xs ml-1">{errors.email}</p>
              )}
            </div>

            {/* Password Input */}
            <div className="space-y-2">
              <div className="relative">
                <Lock className="absolute left-4 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" />
                <Input
                  type={showPassword ? 'text' : 'password'}
                  placeholder="••••••••"
                  value={password}
                  onChange={(e) => {
                    setPassword(e.target.value);
                    if (errors.password) setErrors({ ...errors, password: undefined });
                  }}
                  className={`pl-12 pr-4 py-6 rounded-xl border-2 ${
                    errors.password ? 'border-red-300' : 'border-gray-200'
                  } focus:border-teal-500`}
                />
              </div>
              {errors.password && (
                <p className="text-red-500 text-xs ml-1">{errors.password}</p>
              )}
            </div>

            {/* Remember Me & Sign In */}
            <div className="flex items-center justify-between">
              <div className="flex items-center space-x-2">
                <Checkbox
                  id="remember"
                  checked={rememberMe}
                  onCheckedChange={(checked) => setRememberMe(checked as boolean)}
                />
                <label
                  htmlFor="remember"
                  className="text-sm text-gray-600 cursor-pointer select-none"
                >
                  Remember Me
                </label>
              </div>

              <Button
                type="submit"
                className="bg-teal-600 hover:bg-teal-700 text-white px-8 py-2 rounded-xl"
              >
                Sign In
              </Button>
            </div>

            {/* Links */}
            <div className="space-y-2 text-sm">
              <button
                type="button"
                className="text-teal-600 hover:text-teal-700 block"
                onClick={onShowForgotPassword}
              >
                I forgot my password
              </button>
              <button
                type="button"
                className="text-teal-600 hover:text-teal-700 block"
                onClick={onShowRegister}
              >
                Register here
              </button>
            </div>
          </form>
        </div>

        {/* Demo Credentials */}
        <div className="mt-6 bg-white/10 backdrop-blur-sm rounded-xl p-4 text-white text-xs">
          <p className="mb-2 opacity-90">Demo Credentials:</p>
          <div className="space-y-1">
            <p className="opacity-80">👨‍💼 Landlord:</p>
            <p>📧 landlord@boardinghub.com</p>
            <p className="mb-2">🔒 demo123</p>
            
            <p className="opacity-80">👥 Tenant:</p>
            <p>📧 tenant@boardinghub.com</p>
            <p>🔒 demo123</p>
          </div>
        </div>
      </div>
    </div>
  );
}