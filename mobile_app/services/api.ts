import axios from 'axios';
import AsyncStorage from '@react-native-async-storage/async-storage';
import { Platform } from 'react-native';

// Ganti URL ini dengan IP Address laptop Anda jika menggunakan device fisik
// Contoh: http://192.168.1.5:8000/api
// Untuk Android Emulator gunakan http://10.0.2.2:8000/api
// Untuk iOS Simulator gunakan http://localhost:8000/api
//ipconfig getifaddr en0 

const DEV_API_URL = Platform.select({
    android: 'http://10.35.64.110:8000/api',
    ios: 'http://10.35.64.110:8000/api',
    default: 'http://10.35.64.110:8000/api',
});

const api = axios.create({
    baseURL: DEV_API_URL,
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
    },
});

// Interceptor untuk menyisipkan token
api.interceptors.request.use(
    async (config) => {
        const token = await AsyncStorage.getItem('token');
        if (token) {
            config.headers.Authorization = `Bearer ${token}`;
        }
        return config;
    },
    (error) => {
        return Promise.reject(error);
    }
);

export default api;
