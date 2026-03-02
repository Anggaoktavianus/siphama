import { StyleSheet, View, Text, TouchableOpacity, ScrollView, RefreshControl, Image, StatusBar, Platform } from 'react-native';
import { useSafeAreaInsets } from 'react-native-safe-area-context';
import { useAuth } from '@/context/AuthContext';
import { useState, useCallback } from 'react';
import { FontAwesome } from '@expo/vector-icons';
import { useRouter } from 'expo-router';
import { ThemedText } from '@/components/themed-text';

export default function DashboardScreen() {
  const { user, checkAuth } = useAuth();
  const [refreshing, setRefreshing] = useState(false);
  const router = useRouter();
  const insets = useSafeAreaInsets();

  const onRefresh = useCallback(async () => {
    setRefreshing(true);
    await checkAuth();
    setRefreshing(false);
  }, []);

  return (
    <View style={styles.mainContainer}>
      <StatusBar barStyle="light-content" backgroundColor="#116D3C" />
      <ScrollView
        contentContainerStyle={styles.scrollContainer}
        refreshControl={
          <RefreshControl refreshing={refreshing} onRefresh={onRefresh} tintColor="#fff" title="Pull to refresh" titleColor="#fff" />
        }
      >
        {/* Header Section */}
        <View style={[styles.header, { paddingTop: insets.top + 20 }]}>
          <View style={styles.headerTop}>
            <View>
              <Text style={styles.welcomeLabel}>Selamat Datang,</Text>
              <Text style={styles.userName}>{user?.name}</Text>
              <Text style={styles.userRole}>
                {user?.role?.name === 'penyuluh' ? 'Penyuluh Lapangan' : user?.role?.name}
              </Text>
            </View>
            <TouchableOpacity style={styles.profileButton}>
              <FontAwesome name="user-circle" size={45} color="#A5D6A7" />
            </TouchableOpacity>
          </View>

          {user?.district_id && (
            <View style={styles.locationContainer}>
              <View style={styles.locationIconBg}>
                <FontAwesome name="map-marker" size={16} color="#116D3C" />
              </View>
              <Text style={styles.locationText}>Kec. {user?.district?.name || '-'}</Text>
            </View>
          )}
        </View>

        {/* Content Section */}
        <View style={styles.contentContainer}>

          {/* Quick Stats / Summary Grid - Placeholder for future stats */}
          {/* 
            <View style={styles.statsContainer}>
                <View style={styles.statCard}>
                    <Text style={styles.statNumber}>12</Text>
                    <Text style={styles.statLabel}>Laporan Bulan Ini</Text>
                </View>
                <View style={styles.statCard}>
                    <Text style={styles.statNumber}>5</Text>
                    <Text style={styles.statLabel}>Menunggu Validasi</Text>
                </View>
            </View> 
            */}

          {/* Menu Grid */}
          <Text style={styles.sectionTitle}>Menu Utama</Text>
          <View style={styles.menuGrid}>
            <TouchableOpacity
              style={styles.menuCard}
              onPress={() => router.push('/attack-form')}
              activeOpacity={0.9}
            >
              <View style={[styles.iconContainer, { backgroundColor: '#E8F5E9' }]}>
                <FontAwesome name="bug" size={32} color="#116D3C" />
              </View>
              <View style={styles.menuTextContainer}>
                <Text style={styles.menuTitle}>Lapor Serangan</Text>
                <Text style={styles.menuSubtitle}>Input data serangan OPT baru dari lapangan</Text>
              </View>
              <FontAwesome name="chevron-right" size={14} color="#ccc" />
            </TouchableOpacity>

            <TouchableOpacity
              style={styles.menuCard}
              onPress={() => router.push('/control-form')}
              activeOpacity={0.9}
            >
              <View style={[styles.iconContainer, { backgroundColor: '#E3F2FD' }]}>
                <FontAwesome name="shield" size={32} color="#1565C0" />
              </View>
              <View style={styles.menuTextContainer}>
                <Text style={styles.menuTitle}>Lapor Pengendalian</Text>
                <Text style={styles.menuSubtitle}>Input data pengendalian yang telah dilakukan</Text>
              </View>
              <FontAwesome name="chevron-right" size={14} color="#ccc" />
            </TouchableOpacity>
          </View>

          {/* Recent Activity / Info */}
          <Text style={styles.sectionTitle}>Informasi</Text>
          <View style={styles.infoCard}>
            <View style={styles.infoHeader}>
              <FontAwesome name="info-circle" size={18} color="#116D3C" />
              <Text style={styles.infoTitle}>Tips Penggunaan</Text>
            </View>
            <Text style={styles.infoContent}>
              Pastikan Anda berada di lokasi saat mengambil titik koordinat. Data yang akurat membantu analisis sebaran OPT lebih tepat.
            </Text>
          </View>

        </View>
      </ScrollView>
    </View>
  );
}

const styles = StyleSheet.create({
  mainContainer: {
    flex: 1,
    backgroundColor: '#F5F5F5',
  },
  scrollContainer: {
    paddingBottom: 40,
  },
  header: {
    backgroundColor: '#116D3C',
    paddingHorizontal: 25,
    paddingBottom: 50,
    borderBottomLeftRadius: 35,
    borderBottomRightRadius: 35,
    width: '100%',
    shadowColor: "#000",
    shadowOffset: {
      width: 0,
      height: 4,
    },
    shadowOpacity: 0.15,
    shadowRadius: 10,
    elevation: 8,
    zIndex: 1,
  },
  headerTop: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'flex-start',
    marginBottom: 20,
  },
  welcomeLabel: {
    fontSize: 14,
    color: '#A5D6A7', // Light green
    marginBottom: 5,
    fontWeight: '500',
  },
  userName: {
    fontSize: 24,
    fontWeight: 'bold',
    color: '#FFFFFF',
    marginBottom: 4,
  },
  userRole: {
    fontSize: 14,
    color: '#E8F5E9',
    opacity: 0.9,
    fontStyle: 'italic',
    textTransform: 'capitalize',
  },
  profileButton: {
    padding: 5,
  },
  locationContainer: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: 'rgba(255, 255, 255, 0.15)',
    paddingVertical: 8,
    paddingHorizontal: 15,
    borderRadius: 25,
    alignSelf: 'flex-start',
    borderWidth: 1,
    borderColor: 'rgba(255, 255, 255, 0.2)',
  },
  locationIconBg: {
    backgroundColor: '#fff',
    width: 24,
    height: 24,
    borderRadius: 12,
    justifyContent: 'center',
    alignItems: 'center',
    marginRight: 8,
  },
  locationText: {
    color: '#fff',
    fontSize: 13,
    fontWeight: '600',
  },
  contentContainer: {
    paddingHorizontal: 20,
    marginTop: 20,
    zIndex: 2,
  },
  statsContainer: { // Future use
    flexDirection: 'row',
    justifyContent: 'space-between',
    marginBottom: 25,
  },
  statCard: {
    width: '48%',
    backgroundColor: '#fff',
    padding: 15,
    borderRadius: 15,
    alignItems: 'center',
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.05,
    shadowRadius: 5,
    elevation: 3,
  },
  sectionTitle: {
    fontSize: 18,
    fontWeight: '700',
    color: '#333',
    marginBottom: 15,
    marginLeft: 5,
  },
  menuGrid: {
    gap: 15,
    marginBottom: 30,
  },
  menuCard: {
    backgroundColor: '#fff',
    borderRadius: 20,
    padding: 20,
    flexDirection: 'row',
    alignItems: 'center',
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.05,
    shadowRadius: 10,
    elevation: 4,
  },
  iconContainer: {
    width: 60,
    height: 60,
    borderRadius: 18,
    justifyContent: 'center',
    alignItems: 'center',
    marginRight: 15,
  },
  menuTextContainer: {
    flex: 1,
  },
  menuTitle: {
    fontSize: 16,
    fontWeight: 'bold',
    color: '#333',
    marginBottom: 4,
  },
  menuSubtitle: {
    fontSize: 12,
    color: '#888',
    lineHeight: 16,
  },
  infoCard: {
    backgroundColor: '#fff',
    borderRadius: 15,
    padding: 20,
    borderLeftWidth: 4,
    borderLeftColor: '#116D3C',
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 2 },
    shadowOpacity: 0.05,
    shadowRadius: 5,
    elevation: 2,
    marginBottom: 30,
  },
  infoHeader: {
    flexDirection: 'row',
    alignItems: 'center',
    marginBottom: 10,
  },
  infoTitle: {
    fontSize: 15,
    fontWeight: 'bold',
    color: '#116D3C',
    marginLeft: 8,
  },
  infoContent: {
    fontSize: 13,
    color: '#555',
    lineHeight: 20,
  },
});
