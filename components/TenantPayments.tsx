import { useState } from 'react';
import { Card, CardContent, CardHeader, CardTitle } from './ui/card';
import { Badge } from './ui/badge';
import { Button } from './ui/button';
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogTrigger, DialogDescription } from './ui/dialog';
import { Receipt, Download, CreditCard, Calendar } from 'lucide-react';
import { Label } from './ui/label';
import { Input } from './ui/input';

interface Payment {
  id: string;
  month: string;
  amount: number;
  dueDate: string;
  paidDate?: string;
  status: 'Paid' | 'Pending' | 'Overdue';
  receiptUrl?: string;
}

interface TenantPaymentsProps {
  preview?: boolean;
}

export function TenantPayments({ preview = false }: TenantPaymentsProps) {
  const [isPaymentModalOpen, setIsPaymentModalOpen] = useState(false);

  const payments: Payment[] = [
    { id: '1', month: 'December 2025', amount: 450, dueDate: '2025-12-01', status: 'Pending' },
    { id: '2', month: 'November 2025', amount: 450, dueDate: '2025-11-01', paidDate: '2025-11-01', status: 'Paid', receiptUrl: '#' },
    { id: '3', month: 'October 2025', amount: 450, dueDate: '2025-10-01', paidDate: '2025-10-01', status: 'Paid', receiptUrl: '#' },
    { id: '4', month: 'September 2025', amount: 450, dueDate: '2025-09-01', paidDate: '2025-09-02', status: 'Paid', receiptUrl: '#' },
    { id: '5', month: 'August 2025', amount: 450, dueDate: '2025-08-01', paidDate: '2025-08-01', status: 'Paid', receiptUrl: '#' },
    { id: '6', month: 'July 2025', amount: 450, dueDate: '2025-07-01', paidDate: '2025-07-03', status: 'Paid', receiptUrl: '#' },
  ];

  const displayPayments = preview ? payments.slice(0, 4) : payments;

  const getStatusColor = (status: string) => {
    switch (status) {
      case 'Paid':
        return 'bg-green-500';
      case 'Pending':
        return 'bg-yellow-500';
      case 'Overdue':
        return 'bg-red-500';
      default:
        return 'bg-gray-500';
    }
  };

  const totalPaid = payments.filter(p => p.status === 'Paid').reduce((sum, p) => sum + p.amount, 0);
  const pendingAmount = payments.filter(p => p.status === 'Pending').reduce((sum, p) => sum + p.amount, 0);

  return (
    <Card>
      <CardHeader>
        <div className="flex items-center justify-between">
          <CardTitle className="flex items-center gap-2">
            <Receipt className="w-5 h-5" />
            Payment History
          </CardTitle>
          {!preview && (
            <Dialog open={isPaymentModalOpen} onOpenChange={setIsPaymentModalOpen}>
              <DialogTrigger asChild>
                <Button className="gap-2">
                  <CreditCard className="w-4 h-4" />
                  Make Payment
                </Button>
              </DialogTrigger>
              <DialogContent>
                <DialogHeader>
                  <DialogTitle>Make a Payment</DialogTitle>
                  <DialogDescription>
                    Submit your monthly rent payment securely.
                  </DialogDescription>
                </DialogHeader>
                <div className="space-y-4 py-4">
                  <div className="p-4 bg-blue-50 rounded-lg border border-blue-200">
                    <div className="flex justify-between mb-2">
                      <span className="text-gray-600">Amount Due:</span>
                      <span className="text-2xl text-gray-800">${pendingAmount}</span>
                    </div>
                    <div className="flex justify-between text-sm">
                      <span className="text-gray-600">Due Date:</span>
                      <span className="text-gray-800">December 1, 2025</span>
                    </div>
                  </div>

                  <div className="space-y-2">
                    <Label>Payment Method</Label>
                    <select className="w-full border border-gray-300 rounded-md p-2">
                      <option>Credit Card</option>
                      <option>Debit Card</option>
                      <option>Bank Transfer</option>
                      <option>PayPal</option>
                    </select>
                  </div>

                  <div className="space-y-2">
                    <Label>Card Number</Label>
                    <Input placeholder="1234 5678 9012 3456" />
                  </div>

                  <div className="grid grid-cols-2 gap-4">
                    <div className="space-y-2">
                      <Label>Expiry Date</Label>
                      <Input placeholder="MM/YY" />
                    </div>
                    <div className="space-y-2">
                      <Label>CVV</Label>
                      <Input placeholder="123" type="password" />
                    </div>
                  </div>

                  <Button className="w-full gap-2">
                    <CreditCard className="w-4 h-4" />
                    Pay ${pendingAmount}
                  </Button>
                </div>
              </DialogContent>
            </Dialog>
          )}
        </div>
        {!preview && (
          <div className="grid grid-cols-2 gap-4 mt-4">
            <div className="p-4 bg-green-50 rounded-lg border border-green-200">
              <p className="text-sm text-gray-600 mb-1">Total Paid (2025)</p>
              <p className="text-2xl text-green-700">${totalPaid}</p>
            </div>
            <div className="p-4 bg-yellow-50 rounded-lg border border-yellow-200">
              <p className="text-sm text-gray-600 mb-1">Pending Amount</p>
              <p className="text-2xl text-yellow-700">${pendingAmount}</p>
            </div>
          </div>
        )}
      </CardHeader>
      <CardContent>
        <div className="space-y-3">
          {displayPayments.map((payment) => (
            <div
              key={payment.id}
              className="flex items-center justify-between p-4 bg-gray-50 rounded-lg border border-gray-200 hover:shadow-md transition-shadow"
            >
              <div className="flex items-center gap-4 flex-1">
                <div className="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                  <Receipt className="w-6 h-6 text-blue-600" />
                </div>
                <div>
                  <p className="text-gray-800">{payment.month}</p>
                  <div className="flex items-center gap-3 text-sm text-gray-500 mt-1">
                    <span className="flex items-center gap-1">
                      <Calendar className="w-3 h-3" />
                      Due: {payment.dueDate}
                    </span>
                    {payment.paidDate && (
                      <span>• Paid: {payment.paidDate}</span>
                    )}
                  </div>
                </div>
              </div>
              <div className="flex items-center gap-4">
                <div className="text-right">
                  <p className="text-gray-800">${payment.amount}</p>
                  <Badge className={`${getStatusColor(payment.status)} text-white text-xs`}>
                    {payment.status}
                  </Badge>
                </div>
                {payment.receiptUrl && !preview && (
                  <Button variant="outline" size="sm" className="gap-1">
                    <Download className="w-3 h-3" />
                    Receipt
                  </Button>
                )}
              </div>
            </div>
          ))}
        </div>
        {preview && (
          <Button variant="outline" className="w-full mt-4">
            View All Payments ({payments.length})
          </Button>
        )}
      </CardContent>
    </Card>
  );
}