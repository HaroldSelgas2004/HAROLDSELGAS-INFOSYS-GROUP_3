import { Card, CardContent, CardHeader, CardTitle } from './ui/card';
import { Badge } from './ui/badge';
import { DollarSign, TrendingUp, TrendingDown, Calendar, Download } from 'lucide-react';
import { BarChart, Bar, LineChart, Line, XAxis, YAxis, CartesianGrid, Tooltip, ResponsiveContainer, PieChart, Pie, Cell } from 'recharts';
import { Button } from './ui/button';

export function FinancialOverview() {
  const monthlyData = [
    { month: 'Jan', revenue: 8900, expenses: 2100, profit: 6800 },
    { month: 'Feb', revenue: 9200, expenses: 2300, profit: 6900 },
    { month: 'Mar', revenue: 9500, expenses: 2200, profit: 7300 },
    { month: 'Apr', revenue: 9300, expenses: 2400, profit: 6900 },
    { month: 'May', revenue: 9600, expenses: 2100, profit: 7500 },
    { month: 'Jun', revenue: 9800, expenses: 2500, profit: 7300 },
    { month: 'Jul', revenue: 9900, expenses: 2300, profit: 7600 },
  ];

  const paymentStatus = [
    { name: 'Paid', value: 18, color: '#22c55e' },
    { name: 'Pending', value: 3, color: '#eab308' },
    { name: 'Overdue', value: 1, color: '#ef4444' },
  ];

  const recentTransactions = [
    { id: '1', tenant: 'John Doe', room: '101', amount: 450, date: '2025-11-15', status: 'Completed' },
    { id: '2', tenant: 'Jane Smith', room: '103', amount: 750, date: '2025-11-14', status: 'Completed' },
    { id: '3', tenant: 'Mike Johnson', room: '103', amount: 750, date: '2025-11-13', status: 'Pending' },
    { id: '4', tenant: 'Sarah Wilson', room: '104', amount: 750, date: '2025-11-12', status: 'Completed' },
    { id: '5', tenant: 'David Brown', room: '201', amount: 1200, date: '2025-11-10', status: 'Overdue' },
  ];

  return (
    <div className="space-y-6">
      <div className="flex items-center justify-between">
        <h2 className="text-gray-800">Financial Reports</h2>
        <Button className="gap-2">
          <Download className="w-4 h-4" />
          Export Report
        </Button>
      </div>

      {/* Summary Cards */}
      <div className="grid grid-cols-1 md:grid-cols-4 gap-6">
        <Card>
          <CardContent className="pt-6">
            <div className="flex items-center justify-between mb-2">
              <p className="text-sm text-gray-600">Total Revenue</p>
              <DollarSign className="w-5 h-5 text-green-600" />
            </div>
            <p className="text-2xl text-gray-800 mb-1">$9,900</p>
            <div className="flex items-center gap-1 text-sm text-green-600">
              <TrendingUp className="w-4 h-4" />
              <span>+12% from last month</span>
            </div>
          </CardContent>
        </Card>

        <Card>
          <CardContent className="pt-6">
            <div className="flex items-center justify-between mb-2">
              <p className="text-sm text-gray-600">Total Expenses</p>
              <TrendingDown className="w-5 h-5 text-red-600" />
            </div>
            <p className="text-2xl text-gray-800 mb-1">$2,300</p>
            <div className="flex items-center gap-1 text-sm text-red-600">
              <TrendingUp className="w-4 h-4" />
              <span>+5% from last month</span>
            </div>
          </CardContent>
        </Card>

        <Card>
          <CardContent className="pt-6">
            <div className="flex items-center justify-between mb-2">
              <p className="text-sm text-gray-600">Net Profit</p>
              <DollarSign className="w-5 h-5 text-blue-600" />
            </div>
            <p className="text-2xl text-gray-800 mb-1">$7,600</p>
            <div className="flex items-center gap-1 text-sm text-green-600">
              <TrendingUp className="w-4 h-4" />
              <span>+15% from last month</span>
            </div>
          </CardContent>
        </Card>

        <Card>
          <CardContent className="pt-6">
            <div className="flex items-center justify-between mb-2">
              <p className="text-sm text-gray-600">Collection Rate</p>
              <Calendar className="w-5 h-5 text-purple-600" />
            </div>
            <p className="text-2xl text-gray-800 mb-1">95.5%</p>
            <div className="flex items-center gap-1 text-sm text-green-600">
              <TrendingUp className="w-4 h-4" />
              <span>Excellent</span>
            </div>
          </CardContent>
        </Card>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {/* Revenue Chart */}
        <Card className="lg:col-span-2">
          <CardHeader>
            <CardTitle>Revenue vs Expenses (Last 7 Months)</CardTitle>
          </CardHeader>
          <CardContent>
            <ResponsiveContainer width="100%" height={300}>
              <BarChart data={monthlyData}>
                <CartesianGrid strokeDasharray="3 3" />
                <XAxis dataKey="month" />
                <YAxis />
                <Tooltip />
                <Bar dataKey="revenue" fill="#3b82f6" name="Revenue" />
                <Bar dataKey="expenses" fill="#ef4444" name="Expenses" />
              </BarChart>
            </ResponsiveContainer>
          </CardContent>
        </Card>

        {/* Payment Status Pie Chart */}
        <Card>
          <CardHeader>
            <CardTitle>Payment Status</CardTitle>
          </CardHeader>
          <CardContent>
            <ResponsiveContainer width="100%" height={300}>
              <PieChart>
                <Pie
                  data={paymentStatus}
                  cx="50%"
                  cy="50%"
                  labelLine={false}
                  label={({ name, value }) => `${name}: ${value}`}
                  outerRadius={80}
                  fill="#8884d8"
                  dataKey="value"
                >
                  {paymentStatus.map((entry, index) => (
                    <Cell key={`cell-${index}`} fill={entry.color} />
                  ))}
                </Pie>
                <Tooltip />
              </PieChart>
            </ResponsiveContainer>
            <div className="mt-4 space-y-2">
              {paymentStatus.map((status) => (
                <div key={status.name} className="flex items-center justify-between text-sm">
                  <div className="flex items-center gap-2">
                    <div className="w-3 h-3 rounded-full" style={{ backgroundColor: status.color }}></div>
                    <span className="text-gray-600">{status.name}</span>
                  </div>
                  <span className="text-gray-800">{status.value} tenants</span>
                </div>
              ))}
            </div>
          </CardContent>
        </Card>
      </div>

      {/* Profit Trend */}
      <Card>
        <CardHeader>
          <CardTitle>Profit Trend</CardTitle>
        </CardHeader>
        <CardContent>
          <ResponsiveContainer width="100%" height={250}>
            <LineChart data={monthlyData}>
              <CartesianGrid strokeDasharray="3 3" />
              <XAxis dataKey="month" />
              <YAxis />
              <Tooltip />
              <Line type="monotone" dataKey="profit" stroke="#8b5cf6" strokeWidth={2} name="Profit" />
            </LineChart>
          </ResponsiveContainer>
        </CardContent>
      </Card>

      {/* Recent Transactions */}
      <Card>
        <CardHeader>
          <CardTitle>Recent Transactions</CardTitle>
        </CardHeader>
        <CardContent>
          <div className="space-y-3">
            {recentTransactions.map((transaction) => (
              <div key={transaction.id} className="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                <div className="flex-1">
                  <p className="text-gray-800">{transaction.tenant}</p>
                  <p className="text-sm text-gray-500">Room {transaction.room} • {transaction.date}</p>
                </div>
                <div className="text-right mr-4">
                  <p className="text-gray-800">${transaction.amount}</p>
                </div>
                <Badge
                  className={
                    transaction.status === 'Completed'
                      ? 'bg-green-500 text-white'
                      : transaction.status === 'Pending'
                      ? 'bg-yellow-500 text-white'
                      : 'bg-red-500 text-white'
                  }
                >
                  {transaction.status}
                </Badge>
              </div>
            ))}
          </div>
        </CardContent>
      </Card>
    </div>
  );
}
