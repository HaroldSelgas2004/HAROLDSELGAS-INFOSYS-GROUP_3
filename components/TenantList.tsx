import { useState } from 'react';
import { Card, CardContent, CardHeader, CardTitle } from './ui/card';
import { Badge } from './ui/badge';
import { Button } from './ui/button';
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogTrigger, DialogDescription } from './ui/dialog';
import { Input } from './ui/input';
import { Label } from './ui/label';
import { Avatar, AvatarFallback, AvatarImage } from './ui/avatar';
import { Users, Mail, Phone, MapPin, Calendar, DollarSign, Plus, Eye, Edit, Trash2, Search } from 'lucide-react';

interface Tenant {
  id: string;
  name: string;
  email: string;
  phone: string;
  room: string;
  roomType: string;
  moveInDate: string;
  rent: number;
  paymentStatus: 'Paid' | 'Pending' | 'Overdue';
  avatar?: string;
}

export function TenantList() {
  const [searchQuery, setSearchQuery] = useState('');
  const [isAddTenantOpen, setIsAddTenantOpen] = useState(false);

  const tenants: Tenant[] = [
    { id: '1', name: 'John Doe', email: 'john.doe@email.com', phone: '(555) 123-4567', room: '101', roomType: 'Solo', moveInDate: '2024-01-15', rent: 450, paymentStatus: 'Paid' },
    { id: '2', name: 'Jane Smith', email: 'jane.smith@email.com', phone: '(555) 234-5678', room: '103', roomType: 'Duo', moveInDate: '2024-02-01', rent: 750, paymentStatus: 'Paid' },
    { id: '3', name: 'Mike Johnson', email: 'mike.j@email.com', phone: '(555) 345-6789', room: '103', roomType: 'Duo', moveInDate: '2024-02-01', rent: 750, paymentStatus: 'Pending' },
    { id: '4', name: 'Sarah Wilson', email: 'sarah.w@email.com', phone: '(555) 456-7890', room: '104', roomType: 'Duo', moveInDate: '2024-03-10', rent: 750, paymentStatus: 'Paid' },
    { id: '5', name: 'David Brown', email: 'david.b@email.com', phone: '(555) 567-8901', room: '201', roomType: 'Squad', moveInDate: '2024-01-20', rent: 1200, paymentStatus: 'Overdue' },
    { id: '6', name: 'Emily Davis', email: 'emily.d@email.com', phone: '(555) 678-9012', room: '201', roomType: 'Squad', moveInDate: '2024-01-20', rent: 1200, paymentStatus: 'Paid' },
    { id: '7', name: 'Chris Taylor', email: 'chris.t@email.com', phone: '(555) 789-0123', room: '201', roomType: 'Squad', moveInDate: '2024-01-20', rent: 1200, paymentStatus: 'Paid' },
    { id: '8', name: 'Amanda Lee', email: 'amanda.l@email.com', phone: '(555) 890-1234', room: '201', roomType: 'Squad', moveInDate: '2024-01-20', rent: 1200, paymentStatus: 'Paid' },
  ];

  const filteredTenants = tenants.filter(tenant =>
    tenant.name.toLowerCase().includes(searchQuery.toLowerCase()) ||
    tenant.email.toLowerCase().includes(searchQuery.toLowerCase()) ||
    tenant.room.includes(searchQuery)
  );

  const getPaymentStatusColor = (status: string) => {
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

  const getInitials = (name: string) => {
    return name
      .split(' ')
      .map(n => n[0])
      .join('')
      .toUpperCase();
  };

  return (
    <Card>
      <CardHeader>
        <div className="flex items-center justify-between">
          <CardTitle className="flex items-center gap-2">
            <Users className="w-5 h-5" />
            Tenant Management
          </CardTitle>
          <Dialog open={isAddTenantOpen} onOpenChange={setIsAddTenantOpen}>
            <DialogTrigger asChild>
              <Button size="sm" className="gap-2">
                <Plus className="w-4 h-4" />
                Add Tenant
              </Button>
            </DialogTrigger>
            <DialogContent className="max-w-2xl">
              <DialogHeader>
                <DialogTitle>Add New Tenant</DialogTitle>
                <DialogDescription>
                  Register a new tenant to the boarding house.
                </DialogDescription>
              </DialogHeader>
              <div className="space-y-4 py-4">
                <div className="grid grid-cols-2 gap-4">
                  <div className="space-y-2">
                    <Label>Full Name</Label>
                    <Input placeholder="John Doe" />
                  </div>
                  <div className="space-y-2">
                    <Label>Email</Label>
                    <Input type="email" placeholder="john@example.com" />
                  </div>
                </div>
                <div className="grid grid-cols-2 gap-4">
                  <div className="space-y-2">
                    <Label>Phone Number</Label>
                    <Input placeholder="(555) 123-4567" />
                  </div>
                  <div className="space-y-2">
                    <Label>Room Number</Label>
                    <Input placeholder="101" />
                  </div>
                </div>
                <div className="grid grid-cols-2 gap-4">
                  <div className="space-y-2">
                    <Label>Move-in Date</Label>
                    <Input type="date" />
                  </div>
                  <div className="space-y-2">
                    <Label>Monthly Rent</Label>
                    <Input type="number" placeholder="450" />
                  </div>
                </div>
                <Button className="w-full">Add Tenant</Button>
              </div>
            </DialogContent>
          </Dialog>
        </div>
        <div className="relative mt-4">
          <Search className="w-4 h-4 text-gray-400 absolute left-3 top-1/2 transform -translate-y-1/2" />
          <Input
            placeholder="Search tenants by name, email, or room..."
            className="pl-10"
            value={searchQuery}
            onChange={(e) => setSearchQuery(e.target.value)}
          />
        </div>
      </CardHeader>
      <CardContent>
        <div className="space-y-3">
          {filteredTenants.map((tenant) => (
            <div
              key={tenant.id}
              className="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow"
            >
              <div className="flex items-start justify-between">
                <div className="flex gap-4 flex-1">
                  <Avatar className="w-12 h-12">
                    <AvatarImage src={tenant.avatar} />
                    <AvatarFallback className="bg-blue-600 text-white">
                      {getInitials(tenant.name)}
                    </AvatarFallback>
                  </Avatar>
                  
                  <div className="flex-1">
                    <div className="flex items-center gap-2 mb-2">
                      <h4 className="text-gray-800">{tenant.name}</h4>
                      <Badge className={`${getPaymentStatusColor(tenant.paymentStatus)} text-white text-xs`}>
                        {tenant.paymentStatus}
                      </Badge>
                    </div>
                    
                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-2">
                      <div className="flex items-center gap-2 text-sm text-gray-600">
                        <Mail className="w-4 h-4" />
                        <span>{tenant.email}</span>
                      </div>
                      <div className="flex items-center gap-2 text-sm text-gray-600">
                        <Phone className="w-4 h-4" />
                        <span>{tenant.phone}</span>
                      </div>
                      <div className="flex items-center gap-2 text-sm text-gray-600">
                        <MapPin className="w-4 h-4" />
                        <span>Room {tenant.room} ({tenant.roomType})</span>
                      </div>
                      <div className="flex items-center gap-2 text-sm text-gray-600">
                        <Calendar className="w-4 h-4" />
                        <span>Moved in: {tenant.moveInDate}</span>
                      </div>
                      <div className="flex items-center gap-2 text-sm text-gray-600">
                        <DollarSign className="w-4 h-4" />
                        <span>${tenant.rent}/month</span>
                      </div>
                    </div>
                  </div>
                </div>

                <div className="flex gap-2">
                  <Button variant="outline" size="sm" className="gap-1">
                    <Eye className="w-3 h-3" />
                  </Button>
                  <Button variant="outline" size="sm" className="gap-1">
                    <Edit className="w-3 h-3" />
                  </Button>
                  <Button variant="outline" size="sm" className="gap-1 text-red-600 hover:text-red-700">
                    <Trash2 className="w-3 h-3" />
                  </Button>
                </div>
              </div>
            </div>
          ))}
        </div>
        {filteredTenants.length === 0 && (
          <div className="text-center py-12 text-gray-500">
            <Users className="w-12 h-12 mx-auto mb-3 opacity-30" />
            <p>No tenants found matching your search.</p>
          </div>
        )}
      </CardContent>
    </Card>
  );
}