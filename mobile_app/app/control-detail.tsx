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

export default function ControlDetailScreen() {
    const { id: controlId } = useLocalSearchParams();
    const router = useRouter();
    const [control, setControl] = useState<any>(null);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        if (controlId) {
            fetchControlDetail();
        }
    }, [controlId]);

    const fetchControlDetail = async () => {
        try {
            const response = await api.get(`/controls/${controlId}`);
            setControl(response.data.data || response.data);
        } catch (error) {
            console.error('Error fetching control detail', error);
            Alert.alert('Error', 'Gagal memuat detail pengendalian');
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

    if (!control) {
        return (
            <View style={styles.container}>
                <Text style={styles.errorText}>Data tidak ditemukan</Text>
            </View>
        );
    }

    const attack = control.pest_attack || {};
    const plantingArea = attack.planting_area || {};

    const handleEdit = () => {
        router.push({ pathname: '/control-form', params: { id: controlId } });
    };

    const handleDelete = () => {
        Alert.alert(
            'Konfirmasi Hapus',
            'Apakah Anda yakin ingin menghapus data pengendalian ini?',
            [
                { text: 'Batal', style: 'cancel' },
                {
                    text: 'Hapus',
                    style: 'destructive',
                    onPress: async () => {
                        setLoading(true);
                        try {
                            await api.delete(`/controls/${controlId}`);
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

    return (
        <View style={styles.container}>
            <Stack.Screen options={{
                title: 'Detail Pengendalian',
                headerStyle: { backgroundColor: '#116D3C' },
                headerTintColor: '#fff',
                headerLeft: () => (
                    <TouchableOpacity onPress={() => router.back()} style={{ marginLeft: 10 }}>
                        <FontAwesome name="arrow-left" size={20} color="#fff" />
                    </TouchableOpacity>
                ),
                headerRight: () => (
                    (control.status === 'submitted' || control.status === 'revision') && (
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
                            {format(new Date(control.control_date), 'EEEE, dd MMMM yyyy', { locale: id })}
                        </Text>
                    </View>
                    <View style={styles.statusBadgeWrapper}>
                        {/* Approval Status */}
                        <View style={[
                            styles.statusBadgeContainer,
                            { backgroundColor: getStatusColor(control.status_badge).bg, marginRight: 5 }
                        ]}>
                            <Text style={[
                                styles.statusBadgeText,
                                { color: getStatusColor(control.status_badge).text }
                            ]}>
                                {control.status_label?.toUpperCase() || '-'}
                            </Text>
                        </View>

                        {/* Effectiveness Badge */}
                        <View style={styles.statusBadgeContainer}>
                            <Text style={styles.statusBadgeText}>
                                {control.effectiveness?.replace('_', ' ').toUpperCase() || '-'}
                            </Text>
                        </View>
                    </View>
                </View>

                {/* Location & Commodity (From Attack) */}
                <View style={styles.section}>
                    <Text style={styles.sectionTitle}>Lokasi & Sasaran</Text>
                    <View style={styles.infoRow}>
                        <Text style={styles.label}>Desa</Text>
                        <Text style={styles.value}>{attack.village?.name || plantingArea.village?.name || '-'}</Text>
                    </View>
                    <View style={styles.divider} />
                    <View style={styles.infoRow}>
                        <Text style={styles.label}>Hamparan</Text>
                        <Text style={styles.value}>{attack.total_area ? attack.total_area + ' Ha' : (plantingArea.display_name || '-')}</Text>
                    </View>
                    <View style={styles.divider} />
                    <View style={styles.infoRow}>
                        <Text style={styles.label}>OPT Sasaran</Text>
                        <Text style={styles.value}>{attack.pest_type?.name || '-'}</Text>
                    </View>
                </View>

                {/* Control Method */}
                <View style={styles.section}>
                    <Text style={styles.sectionTitle}>Metode Pengendalian</Text>
                    <Text style={styles.notesText}>{control.control_method_description}</Text>

                    <View style={styles.divider} />

                    <Text style={[styles.label, { marginTop: 10, marginBottom: 5 }]}>Luas & Biaya</Text>
                    <View style={styles.statsGrid}>
                        <View style={styles.statBox}>
                            <Text style={styles.statLabel}>Luas Awal Serangan</Text>
                            <Text style={styles.statValue}>{attack.total_attack_area || 0} Ha</Text>
                        </View>
                        <View style={styles.statBox}>
                            <Text style={styles.statLabel}>Biaya (Rp)</Text>
                            <Text style={styles.statValue}>
                                {control.cost ? Number(control.cost).toLocaleString('id-ID') : '0'}
                            </Text>
                        </View>
                    </View>
                </View>

                {/* Chemical / Pesticides */}
                {control.pesticide_chemical_area > 0 && (
                    <View style={styles.section}>
                        <Text style={styles.sectionTitle}>Pestisida Kimia</Text>
                        <View style={styles.infoRow}>
                            <Text style={styles.label}>Luas Aplikasi</Text>
                            <Text style={styles.value}>{control.pesticide_chemical_area} Ha</Text>
                        </View>
                    </View>
                )}

                {/* Biological / Pesticides */}
                {control.pesticide_biological_area > 0 && (
                    <View style={styles.section}>
                        <Text style={styles.sectionTitle}>Agens Hayati / Nabati</Text>
                        <View style={styles.infoRow}>
                            <Text style={styles.label}>Luas Aplikasi</Text>
                            <Text style={styles.value}>{control.pesticide_biological_area} Ha</Text>
                        </View>
                    </View>
                )}

                {/* Eradication */}
                {control.eradication_area > 0 && (
                    <View style={styles.section}>
                        <Text style={styles.sectionTitle}>Pemusnahan</Text>
                        <View style={styles.infoRow}>
                            <Text style={styles.label}>Luas</Text>
                            <Text style={styles.value}>{control.eradication_area} Ha</Text>
                        </View>
                        <View style={styles.infoRow}>
                            <Text style={styles.label}>Cara</Text>
                            <Text style={styles.value}>{control.eradication_method || '-'}</Text>
                        </View>
                    </View>
                )}

                {/* Other Methods */}
                {control.other_method_area > 0 && (
                    <View style={styles.section}>
                        <Text style={styles.sectionTitle}>Cara Lain</Text>
                        <View style={styles.infoRow}>
                            <Text style={styles.label}>Luas</Text>
                            <Text style={styles.value}>{control.other_method_area} Ha</Text>
                        </View>
                        <View style={styles.infoRow}>
                            <Text style={styles.label}>Metode</Text>
                            <Text style={styles.value}>{control.other_method || '-'}</Text>
                        </View>
                    </View>
                )}

                {/* Notes */}
                {control.notes && (
                    <View style={styles.section}>
                        <Text style={styles.sectionTitle}>Catatan</Text>
                        <Text style={styles.notesText}>{control.notes}</Text>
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
    statusBadgeWrapper: {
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
        backgroundColor: '#e0f2f1',
        paddingHorizontal: 12,
        paddingVertical: 6,
        borderRadius: 20,
    },
    statusBadgeText: {
        fontSize: 12,
        fontWeight: 'bold',
        color: '#00695c',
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
    statsGrid: {
        flexDirection: 'row',
        gap: 15,
        marginTop: 5,
    },
    statBox: {
        flex: 1,
        backgroundColor: '#E8F5E9',
        padding: 15,
        borderRadius: 10,
        alignItems: 'center',
    },
    statLabel: {
        fontSize: 12,
        color: '#116D3C',
        marginBottom: 5,
    },
    statValue: {
        fontSize: 16,
        fontWeight: 'bold',
        color: '#1b5e20',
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
