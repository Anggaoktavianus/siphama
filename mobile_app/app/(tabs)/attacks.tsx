import { StyleSheet, View, Text, FlatList, ActivityIndicator, RefreshControl, StatusBar, TouchableOpacity } from 'react-native';
import { useSafeAreaInsets } from 'react-native-safe-area-context';
import { useState, useCallback, useEffect } from 'react';
import { useRouter, useFocusEffect } from 'expo-router';
import api from '@/services/api';
import { FontAwesome } from '@expo/vector-icons';
import { format } from 'date-fns';
import { id } from 'date-fns/locale';

const getStatusColor = (badge: string) => {
    switch (badge) {
        case 'success': return { bg: '#E8F5E9', text: '#2E7D32' };
        case 'warning': return { bg: '#FFF3E0', text: '#EF6C00' };
        case 'danger': return { bg: '#FFEBEE', text: '#C62828' };
        case 'info': return { bg: '#E3F2FD', text: '#1565C0' };
        case 'secondary': return { bg: '#F5F5F5', text: '#616161' };
        default: return { bg: '#E0E0E0', text: '#424242' };
    }
};

export default function AttacksScreen() {
    const [attacks, setAttacks] = useState<any[]>([]);
    const [loading, setLoading] = useState(true);
    const [refreshing, setRefreshing] = useState(false);
    const insets = useSafeAreaInsets();
    const router = useRouter();

    const fetchAttacks = async () => {
        try {
            const response = await api.get('/attacks');
            setAttacks(response.data.data);
        } catch (error) {
            console.error('Error fetching attacks', error);
        } finally {
            setLoading(false);
            setRefreshing(false);
        }
    };

    useFocusEffect(
        useCallback(() => {
            fetchAttacks();
        }, [])
    );

    const onRefresh = useCallback(() => {
        setRefreshing(true);
        fetchAttacks();
    }, []);

    const renderItem = ({ item }: { item: any }) => (
        <TouchableOpacity
            style={styles.card}
            activeOpacity={0.7}
            onPress={() => router.push({ pathname: '/attack-detail', params: { id: item.id } })}
        >
            <View style={styles.cardHeader}>
                <View style={styles.dateBadge}>
                    <FontAwesome name="calendar" size={12} color="#00695c" style={{ marginRight: 5 }} />
                    <Text style={styles.dateText}>
                        {format(new Date(item.observation_date), 'dd MMM yyyy', { locale: id })}
                    </Text>
                </View>
                <View style={styles.statusBadgeWrapper}>
                    {/* Approval Status */}
                    <View style={[
                        styles.statusBadgeContainer,
                        { backgroundColor: getStatusColor(item.status_badge).bg, marginRight: 5 }
                    ]}>
                        <Text style={[
                            styles.statusBadgeText,
                            { color: getStatusColor(item.status_badge).text }
                        ]}>
                            {item.status_label?.toUpperCase() || '-'}
                        </Text>
                    </View>

                    {/* Severity Level */}
                    <View style={[
                        styles.statusBadgeContainer,
                        { backgroundColor: item.severity_level === 'berat' ? '#ffebee' : '#fff3e0' }
                    ]}>
                        <Text style={[
                            styles.statusBadgeText,
                            { color: item.severity_level === 'berat' ? '#c62828' : '#ef6c00' }
                        ]}>
                            {item.severity_level?.toUpperCase() || '-'}
                        </Text>
                    </View>
                </View>
            </View>

            <View style={styles.cardBody}>
                <View style={styles.row}>
                    <View style={styles.iconContainer}>
                        <FontAwesome name="leaf" size={14} color="#116D3C" />
                    </View>
                    <Text style={styles.cardTitle}>
                        {(item.village?.name || item.planting_area?.village?.name || '-')} - {(item.commodity?.name || item.planting_area?.commodity?.name || '-')}
                    </Text>
                </View>

                <View style={styles.detailRow}>
                    <View style={styles.detailItem}>
                        <Text style={styles.detailLabel}>OPT</Text>
                        <Text style={styles.detailValue}>{item.pest_type?.name || '-'}</Text>
                    </View>
                    <View style={styles.detailDivider} />
                    <View style={styles.detailItem}>
                        <Text style={styles.detailLabel}>Luas</Text>
                        <Text style={styles.detailValue}>{item.total_attack_area} Ha</Text>
                    </View>
                </View>
            </View>
        </TouchableOpacity>
    );

    return (
        <View style={styles.container}>
            <StatusBar barStyle="light-content" backgroundColor="#116D3C" />

            {/* Custom Header */}
            <View style={[styles.header, { paddingTop: insets.top + 20 }]}>
                <View style={styles.headerContent}>
                    <Text style={styles.headerTitle}>Riwayat Serangan</Text>
                    <Text style={styles.headerSubtitle}>Daftar laporan serangan OPT</Text>
                </View>
                <View style={styles.headerIcon}>
                    <FontAwesome name="bug" size={40} color="rgba(255,255,255,0.2)" />
                </View>
            </View>

            {loading ? (
                <ActivityIndicator size="large" color="#116D3C" style={{ marginTop: 50 }} />
            ) : (
                <FlatList
                    data={attacks}
                    renderItem={renderItem}
                    keyExtractor={(item) => item.id.toString()}
                    refreshControl={<RefreshControl refreshing={refreshing} onRefresh={onRefresh} tintColor="#116D3C" />}
                    contentContainerStyle={styles.listContainer}
                    ListEmptyComponent={
                        <View style={styles.emptyContainer}>
                            <FontAwesome name="folder-open-o" size={50} color="#ccc" />
                            <Text style={styles.emptyText}>Belum ada data serangan</Text>
                        </View>
                    }
                />
            )}
        </View>
    );
}

const styles = StyleSheet.create({
    container: {
        flex: 1,
        backgroundColor: '#F5F5F5',
    },
    header: {
        backgroundColor: '#116D3C',
        paddingHorizontal: 25,
        paddingBottom: 30,
        borderBottomLeftRadius: 30,
        borderBottomRightRadius: 30,
        flexDirection: 'row',
        justifyContent: 'space-between',
        alignItems: 'center',
        shadowColor: "#000",
        shadowOffset: { width: 0, height: 4 },
        shadowOpacity: 0.15,
        shadowRadius: 8,
        elevation: 8,
        zIndex: 10,
    },
    headerContent: {
        flex: 1,
    },
    headerTitle: {
        fontSize: 24,
        fontWeight: 'bold',
        color: '#fff',
        marginBottom: 5,
    },
    headerSubtitle: {
        fontSize: 14,
        color: '#E8F5E9',
        opacity: 0.9,
    },
    headerIcon: {
        marginLeft: 15,
    },
    listContainer: {
        padding: 20,
        paddingTop: 20,
    },
    card: {
        backgroundColor: '#fff',
        borderRadius: 16,
        marginBottom: 16,
        padding: 16,
        shadowColor: '#000',
        shadowOffset: { width: 0, height: 2 },
        shadowOpacity: 0.05,
        shadowRadius: 6,
        elevation: 3,
        borderWidth: 1,
        borderColor: 'rgba(0,0,0,0.02)',
    },
    cardHeader: {
        flexDirection: 'row',
        justifyContent: 'space-between',
        alignItems: 'center',
        marginBottom: 12,
        paddingBottom: 12,
        borderBottomWidth: 1,
        borderBottomColor: '#f0f0f0',
    },
    dateBadge: {
        flexDirection: 'row',
        alignItems: 'center',
        backgroundColor: '#e0f2f1',
        paddingHorizontal: 10,
        paddingVertical: 6,
        borderRadius: 20,
    },
    dateText: {
        color: '#00695c',
        fontSize: 12,
        fontWeight: '600',
    },
    statusBadgeContainer: {
        paddingHorizontal: 10,
        paddingVertical: 4,
        borderRadius: 12,
    },
    statusBadgeText: {
        fontSize: 12,
        fontWeight: 'bold',
    },
    cardBody: {
        gap: 10,
    },
    statusBadgeWrapper: {
        flexDirection: 'row',
        alignItems: 'center',
    },
    row: {
        flexDirection: 'row',
        alignItems: 'center',
    },
    iconContainer: {
        width: 24,
        height: 24,
        borderRadius: 12,
        backgroundColor: '#E8F5E9',
        justifyContent: 'center',
        alignItems: 'center',
        marginRight: 10,
    },
    cardTitle: {
        fontSize: 15,
        fontWeight: '700',
        color: '#333',
        flex: 1,
    },
    detailRow: {
        flexDirection: 'row',
        alignItems: 'center',
        marginTop: 5,
        backgroundColor: '#fafafa',
        padding: 10,
        borderRadius: 10,
    },
    detailItem: {
        flex: 1,
        alignItems: 'center',
    },
    detailDivider: {
        width: 1,
        height: '80%',
        backgroundColor: '#e0e0e0',
    },
    detailLabel: {
        fontSize: 11,
        color: '#888',
        marginBottom: 4,
    },
    detailValue: {
        fontSize: 14,
        fontWeight: '600',
        color: '#333',
    },
    emptyContainer: {
        alignItems: 'center',
        marginTop: 80,
    },
    emptyText: {
        color: '#999',
        fontSize: 16,
        marginTop: 10,
    },
});
