import React, { useEffect, useState } from 'react';
import { StyleSheet, View, Text, ScrollView, ActivityIndicator, TouchableOpacity, Alert } from 'react-native';
import { useLocalSearchParams, useRouter, Stack } from 'expo-router';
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

export default function AttackDetailScreen() {
    const { id: attackId } = useLocalSearchParams();
    const router = useRouter();
    const [attack, setAttack] = useState<any>(null);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        if (attackId) {
            fetchAttackDetail();
        }
    }, [attackId]);

    const fetchAttackDetail = async () => {
        try {
            const response = await api.get(`/attacks/${attackId}`);
            setAttack(response.data.data || response.data);
        } catch (error) {
            console.error('Error fetching attack detail', error);
            Alert.alert('Error', 'Gagal memuat detail serangan');
        } finally {
            setLoading(false);
        }
    };

    if (loading) {
        return (
            <View style={styles.loadingContainer}>
                <ActivityIndicator size="large" color="#116D3C" />
            </View>
        );
    }

    if (!attack) {
        return (
            <View style={styles.container}>
                <Text style={styles.errorText}>Data tidak ditemukan</Text>
            </View>
        );
    }

    const handleEdit = () => {
        router.push({ pathname: '/attack-form', params: { id: attackId } });
    };

    const handleDelete = () => {
        Alert.alert(
            'Konfirmasi Hapus',
            'Apakah Anda yakin ingin menghapus data laporan ini? Data yang dihapus tidak dapat dikembalikan.',
            [
                { text: 'Batal', style: 'cancel' },
                {
                    text: 'Hapus',
                    style: 'destructive',
                    onPress: async () => {
                        setLoading(true);
                        try {
                            await api.delete(`/attacks/${attackId}`);
                            Alert.alert('Sukses', 'Data berhasil dihapus', [
                                { text: 'OK', onPress: () => router.back() }
                            ]);
                        } catch (error) {
                            console.error('Delete error', error);
                            Alert.alert('Error', 'Gagal menghapus data');
                            setLoading(false);
                        }
                    }
                }
            ]
        );
    };

    const plantingArea = attack.planting_area || {};

    return (
        <View style={styles.container}>
            <Stack.Screen options={{
                title: 'Detail Serangan',
                headerStyle: { backgroundColor: '#116D3C' },
                headerTintColor: '#fff',
                headerLeft: () => (
                    <TouchableOpacity onPress={() => router.back()} style={{ marginLeft: 10 }}>
                        <FontAwesome name="arrow-left" size={20} color="#fff" />
                    </TouchableOpacity>
                ),
                headerRight: () => (
                    (attack.status === 'submitted' || attack.status === 'revision') && (
                        <TouchableOpacity onPress={handleEdit} style={{ marginRight: 10 }}>
                            <FontAwesome name="pencil" size={20} color="#fff" />
                        </TouchableOpacity>
                    )
                ),
            }} />

            <ScrollView contentContainerStyle={styles.scrollContent}>

                {/* Header Card */}
                <View style={styles.headerCard}>
                    <View style={styles.headerRow}>
                        <FontAwesome name="calendar" size={16} color="#006064" />
                        <Text style={styles.dateText}>
                            {format(new Date(attack.observation_date), 'EEEE, dd MMMM yyyy', { locale: id })}
                        </Text>
                    </View>
                    <View style={[
                        styles.statusBadgeContainer,
                        { backgroundColor: getStatusColor(attack.status_badge).bg }
                    ]}>
                        <Text style={[
                            styles.statusBadgeText,
                            { color: getStatusColor(attack.status_badge).text }
                        ]}>
                            {attack.status_label?.toUpperCase() || '-'}
                        </Text>
                    </View>
                </View>

                {/* Location & Commodity */}
                <View style={styles.section}>
                    <Text style={styles.sectionTitle}>Lokasi & Komoditas</Text>
                    <View style={styles.infoRow}>
                        <Text style={styles.label}>Desa</Text>
                        <Text style={styles.value}>{plantingArea.village?.name || '-'}</Text>
                    </View>
                    <View style={styles.divider} />
                    <View style={styles.infoRow}>
                        <Text style={styles.label}>Hamparan</Text>
                        <Text style={styles.value}>{plantingArea.display_name || '-'}</Text>
                    </View>
                    <View style={styles.divider} />
                    <View style={styles.infoRow}>
                        <Text style={styles.label}>Jenis OPT</Text>
                        <Text style={styles.value}>{attack.pest_type?.name || '-'}</Text>
                    </View>
                </View>

                {/* Total Attack Area */}
                <View style={styles.highlightCard}>
                    <Text style={styles.highlightLabel}>Total Luas Serangan</Text>
                    <Text style={styles.highlightValue}>{attack.total_attack_area} Ha</Text>
                </View>

                {/* Attack Intensity Details */}
                <View style={styles.section}>
                    <Text style={styles.sectionTitle}>Intensitas Serangan</Text>
                    <View style={styles.grid}>
                        <View style={styles.gridItem}>
                            <Text style={styles.gridLabel}>B. Ringan</Text>
                            <Text style={styles.gridValue}>{attack.final_light || 0} Ha</Text>
                        </View>
                        <View style={styles.gridItem}>
                            <Text style={styles.gridLabel}>B. Sedang</Text>
                            <Text style={styles.gridValue}>{attack.final_moderate || 0} Ha</Text>
                        </View>
                        <View style={styles.gridItem}>
                            <Text style={styles.gridLabel}>B. Berat</Text>
                            <Text style={styles.gridValue}>{attack.final_severe || 0} Ha</Text>
                        </View>
                        <View style={styles.gridItem}>
                            <Text style={[styles.gridLabel, { color: '#d32f2f' }]}>Puso</Text>
                            <Text style={[styles.gridValue, { color: '#d32f2f' }]}>{attack.final_puso || 0} Ha</Text>
                        </View>
                    </View>
                </View>

                {/* Reduction & Alert */}
                <View style={styles.section}>
                    <Text style={styles.sectionTitle}>Pengendalian & Panen</Text>
                    <View style={styles.infoRow}>
                        <Text style={styles.label}>Luas Terkendali</Text>
                        <Text style={styles.value}>{attack.controlled_area || 0} Ha</Text>
                    </View>
                    <View style={styles.divider} />
                    <View style={styles.infoRow}>
                        <Text style={styles.label}>Luas Panen</Text>
                        <Text style={styles.value}>{attack.harvested_area || 0} Ha</Text>
                    </View>
                    <View style={styles.divider} />
                    <View style={styles.infoRow}>
                        <Text style={styles.label}>Luas Waspada</Text>
                        <Text style={[styles.value, { color: '#ef6c00' }]}>{attack.alert_area || 0} Ha</Text>
                    </View>
                </View>

                {/* Notes */}
                {attack.notes && (
                    <View style={styles.section}>
                        <Text style={styles.sectionTitle}>Catatan</Text>
                        <Text style={styles.notesText}>{attack.notes}</Text>
                    </View>
                )}

                <TouchableOpacity style={styles.deleteButton} onPress={handleDelete}>
                    <FontAwesome name="trash" size={16} color="#fff" style={{ marginRight: 8 }} />
                    <Text style={styles.deleteButtonText}>Hapus Data</Text>
                </TouchableOpacity>

            </ScrollView>
        </View>
    );
}

const styles = StyleSheet.create({
    container: {
        flex: 1,
        backgroundColor: '#F5F5F5',
    },
    loadingContainer: {
        flex: 1,
        justifyContent: 'center',
        alignItems: 'center',
    },
    scrollContent: {
        padding: 20,
        paddingBottom: 40,
    },
    errorText: {
        fontSize: 18,
        color: '#666',
        textAlign: 'center',
        marginTop: 50,
    },
    headerCard: {
        backgroundColor: '#fff',
        borderRadius: 15,
        padding: 20,
        marginBottom: 20,
        shadowColor: "#000",
        shadowOffset: { width: 0, height: 2 },
        shadowOpacity: 0.1,
        shadowRadius: 4,
        elevation: 3,
        flexDirection: 'row',
        justifyContent: 'space-between',
        alignItems: 'center',
    },
    headerRow: {
        flexDirection: 'row',
        alignItems: 'center',
    },
    dateText: {
        marginLeft: 10,
        fontSize: 16,
        color: '#333',
        fontWeight: '600',
    },
    statusBadgeContainer: {
        backgroundColor: '#e8f5e9',
        paddingHorizontal: 12,
        paddingVertical: 6,
        borderRadius: 20,
    },
    statusBadgeText: {
        fontSize: 12,
        fontWeight: 'bold',
        color: '#1b5e20',
    },
    section: {
        backgroundColor: '#fff',
        borderRadius: 15,
        padding: 20,
        marginBottom: 20,
        shadowColor: "#000",
        shadowOffset: { width: 0, height: 2 },
        shadowOpacity: 0.05,
        shadowRadius: 4,
        elevation: 2,
    },
    sectionTitle: {
        fontSize: 16,
        fontWeight: 'bold',
        color: '#116D3C',
        marginBottom: 15,
    },
    infoRow: {
        flexDirection: 'row',
        justifyContent: 'space-between',
        paddingVertical: 8,
    },
    divider: {
        height: 1,
        backgroundColor: '#f0f0f0',
        marginVertical: 10,
    },
    label: {
        fontSize: 14,
        color: '#666',
    },
    value: {
        fontSize: 14,
        fontWeight: '600',
        color: '#333',
        maxWidth: '60%',
        textAlign: 'right',
    },
    highlightCard: {
        backgroundColor: '#116D3C',
        borderRadius: 15,
        padding: 20,
        marginBottom: 20,
        alignItems: 'center',
        shadowColor: "#116D3C",
        shadowOffset: { width: 0, height: 4 },
        shadowOpacity: 0.3,
        shadowRadius: 5,
        elevation: 5,
    },
    highlightLabel: {
        color: 'rgba(255, 255, 255, 0.9)',
        fontSize: 14,
        marginBottom: 5,
    },
    highlightValue: {
        color: '#fff',
        fontSize: 28,
        fontWeight: 'bold',
    },
    grid: {
        flexDirection: 'row',
        flexWrap: 'wrap',
        justifyContent: 'space-between',
        gap: 15,
    },
    gridItem: {
        width: '45%',
        backgroundColor: '#f9f9f9',
        padding: 15,
        borderRadius: 10,
        alignItems: 'center',
    },
    gridLabel: {
        fontSize: 12,
        color: '#666',
        marginBottom: 5,
    },
    gridValue: {
        fontSize: 16,
        fontWeight: 'bold',
        color: '#333',
    },
    notesText: {
        fontSize: 14,
        color: '#555',
        lineHeight: 22,
    },
    deleteButton: {
        backgroundColor: '#d32f2f',
        flexDirection: 'row',
        justifyContent: 'center',
        alignItems: 'center',
        padding: 15,
        borderRadius: 10,
        marginTop: 10,
    },
    deleteButtonText: {
        color: '#fff',
        fontSize: 16,
        fontWeight: 'bold',
    }
});
