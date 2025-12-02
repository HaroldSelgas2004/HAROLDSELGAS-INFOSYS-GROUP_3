import { Card, CardContent, CardHeader, CardTitle } from './ui/card';
import { Avatar, AvatarFallback } from './ui/avatar';
import { Button } from './ui/button';
import { Input } from './ui/input';
import { Label } from './ui/label';
import { User, Mail, Phone, MapPin, Calendar, Edit, Save, FileText, Download } from 'lucide-react';
import { Badge } from './ui/badge';
import { useState } from 'react';

export function TenantProfile() {
  const [isEditing, setIsEditing] = useState(false);

  const tenantInfo = {
    name: 'John Doe',
    email: 'john.doe@email.com',
    phone: '(555) 123-4567',
    room: '101',
    roomType: 'Solo',
    floor: '1st Floor',
    moveInDate: 'January 15, 2024',
    leaseEnd: 'January 14, 2025',
    rent: '$450/month',
    status: 'Active',
  };

  const documents = [
    { id: '1', name: 'Lease Agreement', date: '2024-01-15', type: 'PDF' },
    { id: '2', name: 'Payment Receipt - Nov 2025', date: '2025-11-01', type: 'PDF' },
    { id: '3', name: 'House Rules', date: '2024-01-15', type: 'PDF' },
    { id: '4', name: 'Emergency Contacts', date: '2024-01-15', type: 'PDF' },
  ];

  const emergencyContacts = [
    { id: '1', name: 'Jane Doe', relationship: 'Sister', phone: '(555) 234-5678' },
    { id: '2', name: 'Robert Doe', relationship: 'Father', phone: '(555) 345-6789' },
  ];

  return (
    <div className="space-y-6">
      <div className="flex items-center justify-between">
        <h2 className="text-gray-800">My Profile</h2>
        <Button
          variant={isEditing ? 'default' : 'outline'}
          onClick={() => setIsEditing(!isEditing)}
          className="gap-2"
        >
          {isEditing ? (
            <>
              <Save className="w-4 h-4" />
              Save Changes
            </>
          ) : (
            <>
              <Edit className="w-4 h-4" />
              Edit Profile
            </>
          )}
        </Button>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {/* Profile Overview */}
        <Card className="lg:col-span-1">
          <CardContent className="pt-6">
            <div className="flex flex-col items-center text-center">
              <Avatar className="w-24 h-24 mb-4">
                <AvatarFallback className="bg-blue-600 text-white text-2xl">JD</AvatarFallback>
              </Avatar>
              <h3 className="text-xl text-gray-800 mb-1">{tenantInfo.name}</h3>
              <p className="text-gray-600 mb-3">Room {tenantInfo.room}</p>
              <Badge className="bg-green-500 text-white mb-4">{tenantInfo.status}</Badge>
              
              <div className="w-full space-y-3 mt-4 text-left">
                <div className="flex items-center gap-3 text-sm">
                  <MapPin className="w-4 h-4 text-gray-400" />
                  <div>
                    <p className="text-gray-500 text-xs">Location</p>
                    <p className="text-gray-800">{tenantInfo.roomType} - {tenantInfo.floor}</p>
                  </div>
                </div>
                <div className="flex items-center gap-3 text-sm">
                  <Calendar className="w-4 h-4 text-gray-400" />
                  <div>
                    <p className="text-gray-500 text-xs">Move-in Date</p>
                    <p className="text-gray-800">{tenantInfo.moveInDate}</p>
                  </div>
                </div>
                <div className="flex items-center gap-3 text-sm">
                  <Calendar className="w-4 h-4 text-gray-400" />
                  <div>
                    <p className="text-gray-500 text-xs">Lease End</p>
                    <p className="text-gray-800">{tenantInfo.leaseEnd}</p>
                  </div>
                </div>
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Personal Information */}
        <Card className="lg:col-span-2">
          <CardHeader>
            <CardTitle className="flex items-center gap-2">
              <User className="w-5 h-5" />
              Personal Information
            </CardTitle>
          </CardHeader>
          <CardContent>
            <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div className="space-y-2">
                <Label>Full Name</Label>
                <Input value={tenantInfo.name} disabled={!isEditing} />
              </div>
              <div className="space-y-2">
                <Label>Email Address</Label>
                <Input value={tenantInfo.email} disabled={!isEditing} />
              </div>
              <div className="space-y-2">
                <Label>Phone Number</Label>
                <Input value={tenantInfo.phone} disabled={!isEditing} />
              </div>
              <div className="space-y-2">
                <Label>Monthly Rent</Label>
                <Input value={tenantInfo.rent} disabled />
              </div>
            </div>
          </CardContent>
        </Card>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {/* Emergency Contacts */}
        <Card>
          <CardHeader>
            <CardTitle className="flex items-center gap-2">
              <Phone className="w-5 h-5" />
              Emergency Contacts
            </CardTitle>
          </CardHeader>
          <CardContent>
            <div className="space-y-3">
              {emergencyContacts.map((contact) => (
                <div key={contact.id} className="p-3 bg-gray-50 rounded-lg border border-gray-200">
                  <p className="text-gray-800 mb-1">{contact.name}</p>
                  <p className="text-sm text-gray-600">{contact.relationship}</p>
                  <p className="text-sm text-gray-600 flex items-center gap-1 mt-1">
                    <Phone className="w-3 h-3" />
                    {contact.phone}
                  </p>
                </div>
              ))}
              {isEditing && (
                <Button variant="outline" className="w-full gap-2">
                  <User className="w-4 h-4" />
                  Add Emergency Contact
                </Button>
              )}
            </div>
          </CardContent>
        </Card>

        {/* Documents */}
        <Card>
          <CardHeader>
            <CardTitle className="flex items-center gap-2">
              <FileText className="w-5 h-5" />
              My Documents
            </CardTitle>
          </CardHeader>
          <CardContent>
            <div className="space-y-3">
              {documents.map((doc) => (
                <div key={doc.id} className="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-200">
                  <div className="flex items-center gap-3">
                    <div className="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                      <FileText className="w-5 h-5 text-red-600" />
                    </div>
                    <div>
                      <p className="text-sm text-gray-800">{doc.name}</p>
                      <p className="text-xs text-gray-500">{doc.date}</p>
                    </div>
                  </div>
                  <Button variant="ghost" size="sm">
                    <Download className="w-4 h-4" />
                  </Button>
                </div>
              ))}
            </div>
          </CardContent>
        </Card>
      </div>

      {/* Account Settings */}
      <Card>
        <CardHeader>
          <CardTitle>Account Settings</CardTitle>
        </CardHeader>
        <CardContent>
          <div className="space-y-4">
            <div className="space-y-2">
              <Label>Change Password</Label>
              <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                <Input type="password" placeholder="Current password" disabled={!isEditing} />
                <Input type="password" placeholder="New password" disabled={!isEditing} />
                <Input type="password" placeholder="Confirm new password" disabled={!isEditing} />
              </div>
            </div>
            {isEditing && (
              <Button variant="outline">Update Password</Button>
            )}
          </div>
        </CardContent>
      </Card>
    </div>
  );
}
