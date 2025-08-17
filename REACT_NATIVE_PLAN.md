# ABANG React Native Mobile App Development Plan

## Project Overview
**App Name**: ABANG - Transportation Service Mobile App  
**Platform**: React Native (iOS & Android)  
**Backend**: Laravel API (already implemented)  
**Service Type**: Modern Jeepney Transportation between San Jose City and Cabanatuan

## Technology Stack

### Core Technologies
- **React Native**: 0.72+ (latest stable)
- **TypeScript**: For type safety
- **React Navigation**: 6.x for navigation
- **Redux Toolkit**: For state management
- **Axios**: For API calls
- **AsyncStorage**: For local storage

### Key Libraries
- **@react-native-async-storage/async-storage**: Local data persistence
- **react-native-maps**: Google Maps integration
- **@react-native-community/geolocation**: Location services
- **react-native-vector-icons**: Icons
- **react-native-paper**: Material Design components
- **react-native-elements**: UI components
- **@react-native-firebase/app**: Firebase integration
- **@react-native-firebase/messaging**: Push notifications
- **react-native-splash-screen**: Splash screen
- **react-native-gesture-handler**: Touch handling

## Project Structure

```
src/
├── api/
│   ├── authApi.ts
│   ├── routeApi.ts
│   ├── driverApi.ts
│   ├── reservationApi.ts
│   └── apiClient.ts
├── components/
│   ├── common/
│   │   ├── Button.tsx
│   │   ├── Input.tsx
│   │   ├── Card.tsx
│   │   └── Loading.tsx
│   ├── maps/
│   │   ├── MapView.tsx
│   │   ├── DriverMarker.tsx
│   │   └── RoutePolyline.tsx
│   └── forms/
│       ├── LoginForm.tsx
│       ├── RegisterForm.tsx
│       └── ReservationForm.tsx
├── screens/
│   ├── auth/
│   │   ├── LoginScreen.tsx
│   │   ├── RegisterScreen.tsx
│   │   └── ForgotPasswordScreen.tsx
│   ├── main/
│   │   ├── HomeScreen.tsx
│   │   ├── RoutesScreen.tsx
│   │   ├── ReservationsScreen.tsx
│   │   ├── DriversScreen.tsx
│   │   └── ProfileScreen.tsx
│   └── modals/
│       ├── LocationPickerModal.tsx
│       └── ReservationDetailsModal.tsx
├── navigation/
│   ├── AppNavigator.tsx
│   ├── AuthNavigator.tsx
│   └── MainNavigator.tsx
├── store/
│   ├── index.ts
│   ├── authSlice.ts
│   ├── routeSlice.ts
│   ├── driverSlice.ts
│   └── reservationSlice.ts
├── utils/
│   ├── constants.ts
│   ├── helpers.ts
│   ├── validation.ts
│   └── storage.ts
├── types/
│   ├── auth.ts
│   ├── route.ts
│   ├── driver.ts
│   └── reservation.ts
└── hooks/
    ├── useAuth.ts
    ├── useLocation.ts
    └── useNotifications.ts
```

## API Integration

### Base API Configuration
```typescript
// src/api/apiClient.ts
import axios from 'axios';
import AsyncStorage from '@react-native-async-storage/async-storage';

const API_BASE_URL = 'http://your-domain.com/api/v1';

const apiClient = axios.create({
  baseURL: API_BASE_URL,
  timeout: 10000,
  headers: {
    'Content-Type': 'application/json',
  },
});

// Request interceptor for auth token
apiClient.interceptors.request.use(
  async (config) => {
    const token = await AsyncStorage.getItem('auth_token');
    if (token) {
      config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
  },
  (error) => Promise.reject(error)
);

// Response interceptor for error handling
apiClient.interceptors.response.use(
  (response) => response,
  async (error) => {
    if (error.response?.status === 401) {
      // Handle token expiration
      await AsyncStorage.removeItem('auth_token');
      // Navigate to login
    }
    return Promise.reject(error);
  }
);

export default apiClient;
```

### API Services
```typescript
// src/api/authApi.ts
import apiClient from './apiClient';

export const authApi = {
  login: (email: string, password: string) =>
    apiClient.post('/login', { email, password }),
  
  register: (userData: RegisterData) =>
    apiClient.post('/register', userData),
  
  logout: () => apiClient.post('/logout'),
  
  getProfile: () => apiClient.get('/profile'),
  
  updateProfile: (profileData: ProfileData) =>
    apiClient.put('/profile', profileData),
};
```

## State Management (Redux Toolkit)

### Auth Slice
```typescript
// src/store/authSlice.ts
import { createSlice, createAsyncThunk } from '@reduxjs/toolkit';
import { authApi } from '../api/authApi';

export const loginUser = createAsyncThunk(
  'auth/login',
  async ({ email, password }: LoginCredentials) => {
    const response = await authApi.login(email, password);
    return response.data;
  }
);

const authSlice = createSlice({
  name: 'auth',
  initialState: {
    user: null,
    token: null,
    isLoading: false,
    error: null,
  },
  reducers: {
    logout: (state) => {
      state.user = null;
      state.token = null;
    },
  },
  extraReducers: (builder) => {
    builder
      .addCase(loginUser.pending, (state) => {
        state.isLoading = true;
        state.error = null;
      })
      .addCase(loginUser.fulfilled, (state, action) => {
        state.isLoading = false;
        state.user = action.payload.data.user;
        state.token = action.payload.data.token;
      })
      .addCase(loginUser.rejected, (state, action) => {
        state.isLoading = false;
        state.error = action.error.message;
      });
  },
});
```

## Screen Implementation

### Login Screen
```typescript
// src/screens/auth/LoginScreen.tsx
import React, { useState } from 'react';
import { View, StyleSheet } from 'react-native';
import { TextInput, Button, Text } from 'react-native-paper';
import { useDispatch, useSelector } from 'react-redux';
import { loginUser } from '../../store/authSlice';

const LoginScreen = ({ navigation }) => {
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const dispatch = useDispatch();
  const { isLoading, error } = useSelector((state) => state.auth);

  const handleLogin = () => {
    dispatch(loginUser({ email, password }));
  };

  return (
    <View style={styles.container}>
      <Text variant="headlineMedium">Welcome to ABANG</Text>
      <TextInput
        label="Email"
        value={email}
        onChangeText={setEmail}
        mode="outlined"
        style={styles.input}
      />
      <TextInput
        label="Password"
        value={password}
        onChangeText={setPassword}
        secureTextEntry
        mode="outlined"
        style={styles.input}
      />
      <Button
        mode="contained"
        onPress={handleLogin}
        loading={isLoading}
        style={styles.button}
      >
        Login
      </Button>
      {error && <Text style={styles.error}>{error}</Text>}
    </View>
  );
};
```

## Development Phases

### Phase 1: Project Setup & Foundation (Week 1)
- [ ] Initialize React Native project with TypeScript
- [ ] Set up development environment (iOS/Android)
- [ ] Configure navigation structure
- [ ] Set up Redux store
- [ ] Create API client and services
- [ ] Implement authentication flow
- [ ] Set up local storage

### Phase 2: Core Features (Week 2-3)
- [ ] Authentication screens (Login/Register)
- [ ] Home dashboard
- [ ] Route listing and details
- [ ] Basic navigation
- [ ] User profile management
- [ ] Error handling and loading states

### Phase 3: Maps & Location (Week 4)
- [ ] Google Maps integration
- [ ] Location services setup
- [ ] Driver location tracking
- [ ] Route visualization
- [ ] Location picker component
- [ ] Real-time location updates

### Phase 4: Reservation System (Week 5)
- [ ] Reservation creation flow
- [ ] Reservation listing
- [ ] Reservation details
- [ ] Cancellation functionality
- [ ] Booking confirmation
- [ ] Payment integration (if needed)

### Phase 5: Real-time Features (Week 6)
- [ ] WebSocket integration
- [ ] Real-time driver tracking
- [ ] Push notifications setup
- [ ] Reservation status updates
- [ ] Live ETA updates
- [ ] Offline functionality

### Phase 6: Polish & Testing (Week 7-8)
- [ ] UI/UX refinements
- [ ] Performance optimization
- [ ] Unit testing
- [ ] Integration testing
- [ ] Bug fixes
- [ ] App store preparation

## Key Features Implementation

### 1. Real-time Driver Tracking
```typescript
// src/hooks/useDriverTracking.ts
import { useState, useEffect } from 'react';
import { driverApi } from '../api/driverApi';

export const useDriverTracking = (driverId: number) => {
  const [driverLocation, setDriverLocation] = useState(null);
  const [isLoading, setIsLoading] = useState(false);

  const fetchDriverLocation = async () => {
    setIsLoading(true);
    try {
      const response = await driverApi.getDriverLocation(driverId);
      setDriverLocation(response.data);
    } catch (error) {
      console.error('Error fetching driver location:', error);
    } finally {
      setIsLoading(false);
    }
  };

  useEffect(() => {
    fetchDriverLocation();
    const interval = setInterval(fetchDriverLocation, 10000); // Update every 10 seconds
    return () => clearInterval(interval);
  }, [driverId]);

  return { driverLocation, isLoading };
};
```

### 2. Push Notifications
```typescript
// src/utils/notifications.ts
import messaging from '@react-native-firebase/messaging';
import AsyncStorage from '@react-native-async-storage/async-storage';

export const setupNotifications = async () => {
  const authStatus = await messaging().requestPermission();
  const enabled = authStatus === messaging.AuthorizationStatus.AUTHORIZED;

  if (enabled) {
    const token = await messaging().getToken();
    await AsyncStorage.setItem('fcm_token', token);
    
    // Send token to backend
    await updateFCMToken(token);
  }
};

export const updateFCMToken = async (token: string) => {
  try {
    await apiClient.post('/profile/fcm-token', { token });
  } catch (error) {
    console.error('Error updating FCM token:', error);
  }
};
```

### 3. Offline Support
```typescript
// src/utils/offlineStorage.ts
import AsyncStorage from '@react-native-async-storage/async-storage';

export const offlineStorage = {
  saveReservation: async (reservation: Reservation) => {
    const reservations = await AsyncStorage.getItem('offline_reservations');
    const parsed = reservations ? JSON.parse(reservations) : [];
    parsed.push(reservation);
    await AsyncStorage.setItem('offline_reservations', JSON.stringify(parsed));
  },

  getOfflineReservations: async () => {
    const reservations = await AsyncStorage.getItem('offline_reservations');
    return reservations ? JSON.parse(reservations) : [];
  },

  syncOfflineData: async () => {
    const reservations = await offlineStorage.getOfflineReservations();
    for (const reservation of reservations) {
      try {
        await reservationApi.createReservation(reservation);
      } catch (error) {
        console.error('Error syncing reservation:', error);
      }
    }
    await AsyncStorage.removeItem('offline_reservations');
  },
};
```

## UI/UX Design

### Color Scheme
```typescript
// src/utils/constants.ts
export const COLORS = {
  primary: '#1976D2',
  secondary: '#FFC107',
  success: '#4CAF50',
  error: '#F44336',
  warning: '#FF9800',
  background: '#FAFAFA',
  surface: '#FFFFFF',
  text: '#212121',
  textSecondary: '#757575',
  border: '#E0E0E0',
};
```

### Typography
```typescript
export const FONTS = {
  regular: 'Roboto-Regular',
  medium: 'Roboto-Medium',
  bold: 'Roboto-Bold',
  sizes: {
    small: 12,
    medium: 14,
    large: 16,
    xlarge: 18,
    xxlarge: 24,
  },
};
```

## Testing Strategy

### Unit Tests
- API service functions
- Redux reducers and actions
- Utility functions
- Component logic

### Integration Tests
- Authentication flow
- API integration
- Navigation flows
- State management

### E2E Tests
- Complete user journeys
- Cross-platform compatibility
- Performance testing

## Deployment Checklist

### Pre-release
- [ ] Code review completed
- [ ] All tests passing
- [ ] Performance testing
- [ ] Security audit
- [ ] Documentation updated

### App Store Preparation
- [ ] App icons and screenshots
- [ ] App description
- [ ] Privacy policy
- [ ] Terms of service
- [ ] Version management

### Post-release
- [ ] Monitoring setup
- [ ] Analytics integration
- [ ] User feedback collection
- [ ] Bug tracking

## Performance Optimization

### 1. Image Optimization
- Use appropriate image formats
- Implement lazy loading
- Cache images locally

### 2. API Optimization
- Implement request caching
- Use pagination for large lists
- Optimize API calls

### 3. Bundle Optimization
- Code splitting
- Tree shaking
- Remove unused dependencies

## Security Considerations

### 1. API Security
- Secure token storage
- HTTPS only
- Input validation

### 2. App Security
- Secure local storage
- Certificate pinning
- Code obfuscation

## Next Steps

1. **Set up React Native environment**
2. **Initialize project with TypeScript**
3. **Configure navigation and state management**
4. **Implement authentication flow**
5. **Test API integration**
6. **Follow development phases**

## Resources

- [React Native Documentation](https://reactnative.dev/)
- [React Navigation](https://reactnavigation.org/)
- [Redux Toolkit](https://redux-toolkit.js.org/)
- [React Native Paper](https://callstack.github.io/react-native-paper/)

---

**Note**: This plan assumes the Laravel backend is fully functional. All API endpoints are ready for integration. 